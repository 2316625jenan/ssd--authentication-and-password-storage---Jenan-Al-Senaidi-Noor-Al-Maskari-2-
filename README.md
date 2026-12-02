# ssd-auth-password-storage-group1

CYSE303 – Secure Software Development · A' Sharqiyah University

## 1. Group members
| Name | Student ID |
|------|-----------|
| Noor AL-Maskari| 2317576 |
| Jenan Al-Senaidi | 2316625 |


## 2. Topic title
*Authentication & Password Storage*

## 3. Summary of the vulnerability
Many apps store passwords as plain text and build SQL queries from user input. An attacker can then
log in without a password (SQL injection), guess passwords without limit, read every password if the
database leaks, or take over an account through a guessable password-reset link. People reuse
passwords, so one leak can break their accounts on other sites too.

| Vulnerable (vulnerable-code/) | Fixed (fixed-code/) |
|---|---|
| Passwords stored as plain text | Salted *scrypt* hashes |
| SQL built from user input | *Parameterized queries* |
| Unlimited login attempts | Account *lock* after 5 failures |
| Any password accepted | *Password policy* (8+ chars, upper, lower, digit) |
| Reset token = md5(username) | Random, hashed, 15-minute, single-use token |
| Error page shows the SQL query | Generic error message |

Flaws are marked # VULN-n and fixes # FIX-n in the two app.py files.

## 4. Tools / technologies used
- *Python 3*: back-end language
- *Flask*: web framework for both apps
- *SQLite*: database for users and reset tokens
- *HTML / CSS / JavaScript*: login, register and reset pages
- *Werkzeug (scrypt)*: salted password hashing in the fixed app
- *attack_demo.py*: our script for SQL injection, brute force and reset-token attacks
- *sqlmap* (optional): automatic SQL injection tool
- *VS Code*: editor with one-click run and demo tasks

## 5. How to run both versions locally
bash
pip install -r requirements.txt

Open two terminals:
bash
python vulnerable-code/app.py     # VULNERABLE -> http://127.0.0.1:5001
python fixed-code/app.py          # FIXED      -> http://127.0.0.1:5002

| App | Test users |
|-----|-----------|
| Vulnerable | admin / admin123, alice / password1 |
| Fixed | admin / Admin#12345, alice / Password1x |
