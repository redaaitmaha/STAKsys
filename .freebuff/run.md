# STAK preview — this thread's worktree

Worktree: `C:\laragon\www\STAK` (same directory as the main checkout).
Stack: Laravel + Vite-built assets + MySQL (Laragon) + Reverb (WebSockets).

## 1. Reproduce the artifacts a fresh checkout needs

Run these once per fresh checkout, from the worktree root:

1. Copy the runtime env from the main checkout (never symlink — paths and
   ports may need adapting per worktree):

   ```
   cp .env .env.local        # bash
   ```
   PowerShell equivalent:
   ```
   Copy-Item .env .env.local -Force
   ```

2. Dependencies — PHP and JS are both required:
   ```
   composer install
   npm install
   ```

3. Build the front-end assets. The app is served in **built-assets mode**
   (there is no `public/hot` file), so `public/build/` must exist and be
   current — editing `resources/js` or `resources/scss` without rebuilding
   changes nothing in the browser:
   ```
   npm run build
   ```

4. Database: the `stak` database lives in Laragon's shared MySQL 8.4 data
   dir. If Laragon is not running, start MySQL with the matching binary and
   the ini that actually exists — `my.ini` ships in the **bin** directory and
   points `datadir` at `C:\laragon\data\mysql-8.4` (there is no `my.ini` in
   the data dir):
   ```
   "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqld.exe" --defaults-file="C:\laragon\bin\mysql\mysql-8.4.3-winx64\my.ini"
   ```
   Start it detached with `Start-Process … -WindowStyle Hidden -PassThru`
   (same recipe as the servers below) rather than `--console`, which blocks.
   Symptom if it is down: every request 500s with
   `SQLSTATE[HY000] [2002] … refused (Connection: mysql, Host: 127.0.0.1,
   Port: 3306)` in `storage/logs/laravel.log`.

PHP binary used throughout (Laragon's PHP is not on PATH):
`C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe`

## 2. How to run the server

Two processes matter: the HTTP server, and Reverb for real-time features.
Reverb is optional for plain page rendering but required for live messages,
the notification badge and the dashboard push tile — without it the browser
console fills with `WebSocket connection … ERR_CONNECTION_REFUSED`.

HTTP server — `php artisan serve`, detached. The registered preview points at
port 8000; keep that port if you want the Preview tab to keep working:

```
powershell -NoProfile -Command "(Start-Process -FilePath 'C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -ArgumentList 'artisan','serve','--host=127.0.0.1','--port=8000' -WorkingDirectory 'C:\laragon\www\STAK' -RedirectStandardOutput 'C:\laragon\www\STAK\.freebuff\preview-a5571945-890c-474f-83b2-0ca1a156fde2.log' -RedirectStandardError 'C:\laragon\www\STAK\.freebuff\preview-a5571945-890c-474f-83b2-0ca1a156fde2.log.err' -WindowStyle Hidden -PassThru).Id"
```

Reverb (WebSockets, port 8080):

```
powershell -NoProfile -Command "(Start-Process -FilePath 'C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -ArgumentList 'artisan','reverb:start' -WorkingDirectory 'C:\laragon\www\STAK' -RedirectStandardOutput 'C:\laragon\www\STAK\.freebuff\reverb.log' -RedirectStandardError 'C:\laragon\www\STAK\.freebuff\reverb.log.err' -WindowStyle Hidden -PassThru).Id"
```

Then confirm each survived and is listening before registering a preview:

```
powershell -NoProfile -Command "Get-Process -Id <pid>"
powershell -NoProfile -Command "Get-NetTCPConnection -LocalPort 8000 -State Listen"
powershell -NoProfile -Command "Get-NetTCPConnection -LocalPort 8080 -State Listen"
```

Notes
- stderr must go to a file **different** from stdout; PowerShell fails if both
  point at one path.
- Name the executable exactly (`php.exe`, `npm.cmd`) — `Start-Process` does not
  resolve shell shims.
- `stak.test` also serves the app through Laragon's Apache, but the preview
  tooling only accepts loopback URLs, so register `http://127.0.0.1:8000`.
- A `npm run dev` Vite watcher may still be running on 5173; it is inert while
  `public/hot` is absent. Kill it or leave it — the preview uses `public/build`.
- App URL config: `APP_URL=http://stak.test`, Reverb on `127.0.0.1:8080`
  (`REVERB_APP_KEY=staklocaldevkey`).
- After changing Blade files: `php artisan view:clear`.
