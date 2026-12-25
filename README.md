# Purchase Requisition Software — FYP Project

Laravel 12 + MySQL web application. Employee purchase request (requisition) banata hai,
woh 3-level approval chain (Department Head → Finance Officer → Procurement Officer)
se guzarti hai, budget check hota hai, AI anomaly flag lag sakta hai, aur approve
hone par Purchase Order banta hai.

## XAMPP par chalane ke steps (Windows)

1. **XAMPP 64-bit (PHP 8.2 ya 8.3)** install karein `C:\xampp` mein.
   XAMPP Control Panel se **Apache** aur **MySQL** Start karein.
2. **Composer** install karein (getcomposer.org). PHP path pooche to `C:\xampp\php\php.exe` dein.
3. Is project ka folder copy karein, masalan `C:\xampp\htdocs\purchase-requisition-software`.
4. Browser mein `http://localhost/phpmyadmin` kholein, naya database banayein:
   **`purchase_requisition`**
5. Project folder mein `.env.example` ki copy bana kar naam **`.env`** rakhein.
   (MySQL settings pehle se likhi hain: database `purchase_requisition`, user `root`, password khaali.)
6. Project folder mein terminal (CMD) kholein aur ye commands chalain:
   ```
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
7. Browser mein kholein: **http://localhost:8000**

## Demo Accounts (sab ka password: `password`)

| Role | Email |
|---|---|
| Administrator | admin@prs.local |
| Employee | employee@prs.local |
| Department Head | head@prs.local |
| Finance Officer | finance@prs.local |
| Procurement Officer | procurement@prs.local |

Demo data pehle se hai: 4 departments, budgets, 3 vendors, aur requisitions
draft / pending / approved / PO-created halat mein.

## Python Anomaly Service (optional)

```
python python/anomaly_service.py
```
Phir `.env` mein `ANOMALY_SERVICE_URL=http://127.0.0.1:5001` likh dein.
Agar Python service band ho to Laravel khud PHP rules se check kar leta hai —
submission kabhi rukti nahi (SRS FR-6).

## Project ke hisse — viva ke liye samjh

- **HTML (Blade views, `resources/views/`)**: page ka structure — forms, tables, buttons.
  Blade Laravel ka template engine hai; `{{ }}` mein PHP variable print hota hai.
- **CSS (Bootstrap 5 CDN)**: design/styling. `btn btn-primary`, `card`, `table`
  jaisi classes ready-made design deti hain, is liye alag CSS kam likhni parti hai.
- **JavaScript (requisition form mein)**: "Add Item" button se nayi row banti hai
  aur quantity × price ka total baghair page reload kiye live update hota hai.
- **Routes (`routes/web.php`)**: konsa URL kis controller ko jayega.
  `role:` middleware har route ko sirf allowed roles ke liye kholta hai (RBAC).
- **Controllers (`app/Http/Controllers/`)**: request lete hain, validation karte hain,
  database se kaam karwa kar view wapas bhejte hain. Ye MVC ka "C" hai.
- **Models (`app/Models/`)**: har database table ka PHP class (Eloquent ORM).
  Masalan `Requisition` model ke relations: `items()`, `approvals()`, `requester()`.
- **Migrations (`database/migrations/`)**: database tables banane ka code.
  `php artisan migrate` chalane se saari tables ban jati hain — phpMyAdmin mein
  haath se table banane ki zaroorat nahi.
- **Seeders (`database/seeders/`)**: demo data (users, departments, budgets) dalta hai.
- **Approval workflow (`ApprovalController`)**: `current_level` 1→2→3 hota hai.
  Apni request khud approve nahi kar sakte, bari se bahar approve nahi kar sakte,
  reject/return par comment lazmi hai.
- **Budget (`budgets` table)**: allocated − committed − spent = remaining.
  Final approval par amount "committed", PO banne par "spent" ho jata hai.
  Request remaining se bari ho to **Over Budget** flag lag jata hai.
- **Anomaly detection (`app/Services/AnomalyService.php` + `python/`)**:
  rules se score banta hai — department average se 3 guna zyada amount,
  bohat zyada quantity, 7 din ke andar duplicate item. Score 40+ ho to flag.
  Ye sirf flag karta hai, approve/reject insaan hi karta hai.
- **Notifications + Audit Trail**: har step par mutalliq user ko in-system
  notification jati hai, aur har action `audit_logs` mein record hota hai
  (kis ne, kab, kya kiya) — ye record edit/delete nahi ho sakta.

## Security points (viva mein kaam aayenge)

- Passwords hashed store hote hain (bcrypt), plain text kabhi nahi.
- Har form mein `@csrf` token hai — CSRF attack se hifazat.
- Eloquent ORM SQL injection se bachata hai.
- Role middleware + controller checks: employee sirf apni requisitions dekhta hai,
  department head sirf apne department ki.
