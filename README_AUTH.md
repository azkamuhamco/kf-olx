# Auth Pages

- login form: `login.html` -> POST `login.php`
- register form: `register.html` -> POST `register.php`
- logout endpoint: `logout.php`

Passwords are stored using `password_hash` (bcrypt) and verified with `password_verify`.

Note: sample password hashes in `kf_olx.sql` are placeholders; create a new account via `register.html` to login.
