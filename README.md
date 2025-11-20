# PHP5 + GitHub Login (OAuth) – Ready Starter

This is a minimal, **PHP5-compatible** GitHub OAuth login example. It includes:
- OAuth flow (authorization code → access token)
- User info + emails fetch
- MySQL save (insert/update) via `mysqli` prepared statements
- Simple session login / logout
- Example schema

## 1) Configure

1. Copy all files to your PHP5 web root (HTTPS recommended).
2. Duplicate `config.sample.php` → rename to `config.php` and fill in values:
   - `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET`
   - `BASE_URL` (e.g. `https://kimtaja.com`)
   - DB settings
3. In GitHub → Settings → Developer settings → OAuth Apps:
   - **Authorization callback URL** = `https://your-domain/github_callback.php` (must match `BASE_URL`)

## 2) DB
Run `schema.sql` in your MySQL.
If your MySQL is too old for `ON UPDATE CURRENT_TIMESTAMP`, remove that part and update `updated_at` manually.

## 3) Test
- Open `/index.php`
- Click **Sign in with GitHub**
- After login, you should see your profile info and saved DB row.

## 4) Files
- `index.php` – home page + login button + session view
- `github_login.php` – start OAuth flow
- `github_callback.php` – exchange code → token, fetch user, upsert DB, set session
- `logout.php` – end session
- `db.php` – DB connection helper (`mysqli`)
- `functions.php` – helpers (redirect, safe_get, pickEmail)
- `config.sample.php` – copy to `config.php` and edit
- `schema.sql` – DB schema

## 5) Notes
- Use HTTPS for production.
- Keep `GITHUB_CLIENT_SECRET` out of version control.
- If email is private on GitHub, we use the `/user/emails` endpoint to get it (when available).

Enjoy!
