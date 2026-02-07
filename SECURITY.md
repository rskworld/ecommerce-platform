# Security

E-commerce Platform – rskworld.in  
Author: Molla Samser (Founder - RSK World) | Year: 2026

---

## Reporting a Vulnerability

If you discover a security issue, please report it responsibly:

- **Email:** help@rskworld.in or support@rskworld.in  
- **Website:** https://rskworld.in/contact.php  

Do not open a public issue for security vulnerabilities. We will respond and work with you to fix the issue.

---

## Security Practices in This Project

- Passwords are hashed with PHP `password_hash()` (bcrypt).
- User input is escaped for HTML output where needed.
- SQL uses prepared statements (PDO) to reduce injection risk.
- Session-based auth; admin area checks role.
- File uploads (product images) are restricted by extension (e.g. jpg, png, gif, webp).

---

## Recommendations for Production

- Use **HTTPS**.
- Set strong **DB credentials** and restrict DB access.
- Keep **PHP** and **MySQL** updated.
- Change default admin password and avoid default demo logins in production.
- Restrict write permissions on **uploads/** and validate/sanitize uploaded files.
- Consider rate limiting and CAPTCHA on login/contact if needed.

---

## License

This project is under the [MIT License](LICENSE).  
RSK World – https://rskworld.in
