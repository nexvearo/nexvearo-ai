#!/usr/bin/env python3
"""
SHA-256 delta-diff cPanel FTPS deploy script using lftp.

Why lftp?
cPanel's Pure-FTPd frequently drops Node.js basic-ftp passive TLS data sockets
with `ECONNRESET (data socket)` due to TLS session reuse & EPSV handling.
lftp handles TLS session reuse, PASV fallback, and automatic retries reliably.
"""

from __future__ import annotations

import hashlib
import json
import os
import re
import subprocess
import sys
import tempfile
from pathlib import Path

STATE_FILE = ".nexvearo-deploy-state.json"
BULK_THRESHOLD = 250

EXCLUDE_DIRS = {
    ".git",
    ".github",
    "node_modules",
    "tests",
    ".phpunit.cache",
    "storage/logs",
    "storage/framework/sessions",
    "storage/framework/cache",
    "storage/framework/views",
    "storage/framework/testing",
}

EXCLUDE_FILES = {
    ".env",
    ".env.backup",
    ".env.production",
    ".gitignore",
    ".gitattributes",
    ".editorconfig",
    ".phpunit.result.cache",
    "database/database.sqlite",
    STATE_FILE,
    ".ftp-deploy-sync-state.json",
}

LFTP_EXCLUDE_REGEX = [
    r"(^|/)\.git($|/)",
    r"(^|/)\.github($|/)",
    r"(^|/)\.gitignore$",
    r"(^|/)\.gitattributes$",
    r"(^|/)\.editorconfig$",
    r"^\.env$",
    r"^\.env\.backup$",
    r"^\.env\.production$",
    r"^node_modules/",
    r"^tests/",
    r"^\.phpunit\.cache/",
    r"^\.phpunit\.result\.cache$",
    r"^storage/logs/",
    r"^storage/framework/sessions/",
    r"^storage/framework/cache/",
    r"^storage/framework/views/",
    r"^storage/framework/testing/",
    r"^database/database\.sqlite$",
    r"^\.nexvearo-deploy-state\.json$",
    r"^\.ftp-deploy-sync-state\.json$",
    r"\.pdf$",
]


def lftp_quote(value: str) -> str:
    """Safely double-quote a value for lftp commands."""
    escaped = value.replace("\\", "\\\\").replace('"', '\\"').replace("$", "\\$")
    return f'"{escaped}"'


def normalize_host(raw: str) -> str:
    cleaned = raw.strip()
    cleaned = re.sub(r"^ftps?://", "", cleaned, flags=re.IGNORECASE)
    return cleaned.rstrip("/")


def normalize_remote_dir(raw: str) -> str:
    cleaned = raw.strip()
    if cleaned in ("", "/", "./", "."):
        return "."
    return cleaned.rstrip("/")


def is_excluded(rel_posix: str) -> bool:
    if rel_posix.lower().endswith(".pdf"):
        return True
    if rel_posix in EXCLUDE_FILES:
        return True
    parts = rel_posix.split("/")
    if parts[0] in {".git", ".github", "node_modules", "tests", ".phpunit.cache"}:
        return True
    for prefix in EXCLUDE_DIRS:
        if rel_posix == prefix or rel_posix.startswith(prefix + "/"):
            return True
    return False


def build_manifest(root: Path) -> dict[str, str]:
    manifest: dict[str, str] = {}
    for dirpath, dirnames, filenames in os.walk(root):
        rel_dir = Path(dirpath).relative_to(root).as_posix()
        if rel_dir == ".":
            rel_dir = ""

        # Prune excluded directories early for speed
        kept_dirs = []
        for d in sorted(dirnames):
            candidate = f"{rel_dir}/{d}" if rel_dir else d
            if not is_excluded(candidate):
                kept_dirs.append(d)
        dirnames[:] = kept_dirs

        for fname in sorted(filenames):
            rel = f"{rel_dir}/{fname}" if rel_dir else fname
            if is_excluded(rel):
                continue
            fpath = root / rel
            if not fpath.is_file():
                continue
            h = hashlib.sha256()
            with fpath.open("rb") as fh:
                for chunk in iter(lambda: fh.read(65536), b""):
                    h.update(chunk)
            manifest[rel] = h.hexdigest()
    return manifest


def run_lftp(commands: list[str], host: str, user: str, password: str, allow_fail: bool = False) -> subprocess.CompletedProcess[str]:
    script_lines = [
        "set cmd:fail-exit yes" if not allow_fail else "set cmd:fail-exit no",
        "set ftp:ssl-allow yes",
        "set ftp:ssl-protect-data yes",
        "set ssl:verify-certificate no",
        "set ftp:passive-mode yes",
        "set ftp:prefer-epsv no",
        "set net:timeout 60",
        "set net:max-retries 6",
        "set net:reconnect-interval-base 3",
        "set net:reconnect-interval-multiplier 1",
        "set xfer:clobber yes",
        f"open -u {lftp_quote(user)},{lftp_quote(password)} {lftp_quote(host)}",
        *commands,
        "bye",
    ]

    fd, script_path = tempfile.mkstemp(prefix="nexvearo-lftp-", suffix=".lftp")
    try:
        os.chmod(script_path, 0o600)
        with os.fdopen(fd, "w", encoding="utf-8") as fh:
            fh.write("\n".join(script_lines) + "\n")
        return subprocess.run(
            ["lftp", "-f", script_path],
            text=True,
            capture_output=True,
        )
    finally:
        try:
            os.remove(script_path)
        except OSError:
            pass


def main() -> int:
    raw_host = os.environ.get("FTP_SERVER", "")
    user = os.environ.get("FTP_USERNAME", "")
    password = os.environ.get("FTP_PASSWORD", "")
    remote_dir = normalize_remote_dir(os.environ.get("FTP_SERVER_DIR", ""))

    if not raw_host or not user or not password:
        print("ERROR: FTP_SERVER, FTP_USERNAME, and FTP_PASSWORD must be set.", file=sys.stderr)
        return 1

    host = normalize_host(raw_host)
    root = Path.cwd()

    print(f"Building SHA-256 manifest for workspace (target dir: {remote_dir})...")
    local_manifest = build_manifest(root)
    print(f"Total deployable files: {len(local_manifest)}")

    # Attempt to download remote state manifest
    remote_manifest: dict[str, str] | None = None
    with tempfile.TemporaryDirectory(prefix="nexvearo-state-") as tmpdir:
        local_state_download = Path(tmpdir) / STATE_FILE
        state_remote_path = f"{remote_dir}/{STATE_FILE}" if remote_dir != "." else STATE_FILE
        res = run_lftp(
            [f"get -e {lftp_quote(state_remote_path)} -o {lftp_quote(str(local_state_download))}"],
            host,
            user,
            password,
            allow_fail=True,
        )
        if local_state_download.is_file():
            try:
                data = json.loads(local_state_download.read_text(encoding="utf-8"))
                if isinstance(data, dict) and isinstance(data.get("files"), dict):
                    remote_manifest = data["files"]
                    print(f"Loaded remote state manifest ({len(remote_manifest)} files tracked).")
            except Exception as exc:
                print(f"Warning: could not parse remote state manifest ({exc}); falling back to mirror.")
        else:
            if res.stderr.strip():
                print("Remote state manifest not found (initial lftp deploy).")

        # Save new state JSON ready to upload after successful sync
        new_state_path = Path(tmpdir) / STATE_FILE
        new_state_path.write_text(json.dumps({"version": 1, "files": local_manifest}, sort_keys=True), encoding="utf-8")

        if remote_manifest is None:
            added_or_modified = sorted(local_manifest.keys())
            deleted: list[str] = []
            use_mirror = True
        else:
            added_or_modified = sorted(
                rel for rel, digest in local_manifest.items() if remote_manifest.get(rel) != digest
            )
            deleted = sorted(rel for rel in remote_manifest.keys() if rel not in local_manifest)
            use_mirror = len(added_or_modified) > BULK_THRESHOLD

        unchanged = len(local_manifest) - len(added_or_modified)
        print(
            f"Delta summary -> upload: {len(added_or_modified)}, delete: {len(deleted)}, unchanged: {unchanged}"
        )

        if not use_mirror and not added_or_modified and not deleted:
            print("No file changes detected. Skipping FTPS transfer.")
            return 0

        cmds: list[str] = []
        if remote_dir != ".":
            cmds.append(f"cd {lftp_quote(remote_dir)}")

        # Always guarantee required Laravel runtime directories exist on cPanel
        # even though their contents are excluded from FTPS syncing.
        for runtime_dir in (
            "storage/framework/views",
            "storage/framework/cache/data",
            "storage/framework/sessions",
            "storage/logs",
            "storage/app/public",
            "bootstrap/cache",
        ):
            cmds.append(f"mkdir -p -f {lftp_quote(runtime_dir)}")

        if use_mirror:
            print(f"Running lftp mirror (--reverse --parallel=3 --continue) into {remote_dir}...")
            excludes = " ".join(f"--exclude {lftp_quote(pat)}" for pat in LFTP_EXCLUDE_REGEX)
            cmds.append(f"mirror --reverse --parallel=3 --continue --only-newer {excludes} . .")
            for rel in deleted:
                cmds.append(f"rm -f {lftp_quote(rel)}")
        else:
            parent_dirs = sorted({str(Path(rel).parent.as_posix()) for rel in added_or_modified if "/" in rel})
            for pdir in parent_dirs:
                cmds.append(f"mkdir -p -f {lftp_quote(pdir)}")
            for rel in added_or_modified:
                cmds.append(f"put {lftp_quote(rel)} -o {lftp_quote(rel)}")
            for rel in deleted:
                cmds.append(f"rm -f {lftp_quote(rel)}")

        # Always upload updated SHA-256 manifest at the end
        cmds.append(f"put {lftp_quote(str(new_state_path))} -o {lftp_quote(STATE_FILE)}")

        deploy_res = run_lftp(cmds, host, user, password, allow_fail=False)
        if deploy_res.stdout.strip():
            print(deploy_res.stdout.strip())
        if deploy_res.returncode != 0:
            print("ERROR: lftp deployment failed:", file=sys.stderr)
            print(deploy_res.stderr.strip(), file=sys.stderr)
            return deploy_res.returncode

    print("FTPS delta deploy completed cleanly.")
    return 0


if __name__ == "__main__":
    sys.exit(main())
