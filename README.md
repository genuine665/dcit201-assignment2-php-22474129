# DCIT 201: Programming I - Assignment 2 (PHP)

- **Full Name:** Emmanuel Frimpong
- **Student ID:** 22474129
- **Repository Link:** https://github.com/genuine665/dcit201-assignment2-php-22474129

---

## How to Run Each Question

Open a terminal in the root directory of the repository (`dcit201-assignment2-php-22474129`) and run the commands for each folder:

### Question 1: Encapsulation
```bash
cd q1-encapsulation
php index.php
```

### Question 2: Inheritance
```bash
cd q2-inheritance
php index.php
```

### Question 3: Polymorphism
```bash
cd q3-polymorphism
php index.php
```

### Question 4: Abstraction
```bash
cd q4-abstraction
php index.php
```

---

## Program Outputs

### Question 1 Output
```text
Student: Emmanuel Frimpong (ID: 22474129)
Initial Average: 0

Add DCIT 201 (85): true
Add DCIT 203 (72): true
Add MATH 223 (58): true
Add Score > 100 (105): false
Add Duplicate (DCIT 201): false
Add Bad Code (dcit201): false

Course Count: 3
Average Score: 71.67
Grade DCIT 201: A
Grade DCIT 203: B
Grade MATH 223: D+
Grade STAT 221 (Not Added): N/A

Caught empty name error: Name cannot be empty.
Caught private property access: Cannot access private property StudentRecord::$scores
Caught readonly modification: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2 Output
```text
--- Product Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-12-01
Electric Kettle (EL-101) - GHS 180.00 | Warranty: 12 months
Samsung Galaxy A55 (SP-201) - GHS 4500.00 | Warranty: 24 months | Storage: 256GB

--- Expiry Check (Today: 2026-12-23) ---
Is Jasmine Rice expired? No
Is Fresh Milk expired? Yes

--- Applying 10% Discount to Smartphone ---
Samsung Galaxy A55 (SP-201) - GHS 4050.00 | Warranty: 24 months | Storage: 256GB

--- Inheritance Checks ---
Is SmartPhone instanceof Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Question 3 Output
```text
--- Checkout Summary (Amount: GHS 200.00) ---
Method: MTN Mobile Money (0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 0366 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash Payment | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total of All Fees: GHS 10.50

Caught invalid mobile money number: Phone number must be 10 digits starting with 0.
```

### Question 4 Output
```text
--- CSV Export ---
Student ID,Name,Lab Score
22474129,Emmanuel Frimpong,92
22471002,Ama Mensah,85
22473045,Kwame Boateng,78
Total records: 3 | Generated on 2026-12-23

--- Markdown Export ---
# DCIT 201 Lab Scores

| Student ID | Name | Lab Score |
| --- | --- | --- |
| 22474129 | Emmanuel Frimpong | 92 |
| 22471002 | Ama Mensah | 85 |
| 22473045 | Kwame Boateng | 78 |

*Total records: 3 | Generated on 2026-12-23*

Saved CSV report to: output/lab_scores.csv
Saved Markdown report to: output/lab_scores.md

Caught abstract class instantiation: Cannot instantiate abstract class ReportExporter
```

---

## README Questions & Answers

### Question 1: Encapsulation
**Difference between `private` and `readonly`, and why `$studentId` is `public readonly` while `$scores` is `private`:**
- **`private` vs. `readonly`:** `private` controls **visibility**—only code inside the `StudentRecord` class can read or modify the property. `readonly` controls **mutability**—once assigned in the constructor, the property can never be changed again, even from inside the class.
- **Why `$studentId` is `public readonly`:** External code needs to read a student's ID freely without requiring a getter, so making it `public` is convenient, while `readonly` guarantees the ID stays permanently locked after creation.
- **Why `$scores` is `private`:** Scores must be hidden from direct outside modification while still allowing new courses to be added over time. Making `$scores` `private` forces every score through `addScore()` so invalid course codes, out-of-range scores, and duplicates are rejected.

### Question 2: Inheritance
**Why `SmartPhone` can use `$this->name` but not `$this->sku`:**
- In `Product`, `$name` is declared `protected`, which allows `Product` and all of its subclasses (`ElectronicItem` and `SmartPhone`) to access it directly.
- `$sku` is declared `private`, which restricts access strictly to `Product` itself—subclasses cannot read or modify `$this->sku` directly and must use `getSku()`.

**Error when overriding `getSku()` in `FoodItem`:**
```text
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 15
```
**Explanation:** `getSku()` is declared with the `final` keyword in `Product`. PHP prevents any subclass from overriding a `final` method so that stock code retrieval works consistently across every product type.

### Question 3: Polymorphism
**How `checkout()` gives a different result for each object although its code never changes:**
- `checkout(PaymentMethod $method, float $amount)` relies on the `PaymentMethod` interface instead of checking specific class types. At runtime, PHP uses **dynamic dispatch** (polymorphism) to run the specific `getName()` and `getFee()` method belonging to whichever payment object (`MobileMoney`, `CardPayment`, `CashPayment`, or `BankTransfer`) was passed in.

**What to add and what not to change to support a new payment type (e.g., Gift Voucher):**
- **What to add:** Create one new class `GiftVoucher implements PaymentMethod` with its own `getName()` and `getFee(float $amount)` methods.
- **What not to change:** The `checkout()` function, the `PaymentMethod` interface, and all existing payment classes (`MobileMoney`, `CardPayment`, `CashPayment`, `BankTransfer`) do not need any changes.

### Question 4: Abstraction
**Why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract`:**
- This uses the **Template Method pattern**. `export()` defines the fixed step-by-step sequence (header, rows, footer) required for every report, so marking it `final` prevents subclasses from altering that order.
- `formatHeader()` and `formatRow()` are `abstract` because each file format structures text differently (commas for CSV vs. pipes for Markdown), requiring each concrete subclass to provide its own formatting rules.

**Roles of the Interface, Abstract Class, and Trait:**
- **Interface (`Exportable`):** Defines the public contract (`export()` and `getFileExtension()`) that functions like `saveReport()` depend on without needing to know how each exporter works internally.
- **Abstract Class (`ReportExporter`):** Holds shared state (`$title`, `$date`), shared footer formatting, and the `final` `export()` template method while leaving format-specific methods abstract.
- **Trait (`Timestampable`):** Provides reusable horizontal behavior (`stamp()`) that can be shared with `ReportExporter` (or any other unrelated class) without needing inheritance.

---


## AI Tool Usage Statement
I wrote my own PHP code for this assignment. I used an AI assistant only as a guide to understand PHP 8 syntax, clarify object-oriented concepts, troubleshoot errors, and organize this README. I ran, tested, and verified every line of code myself.
