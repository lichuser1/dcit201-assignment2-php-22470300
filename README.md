# DCIT 201 Assignment 2 (PHP)

* **Full Name:** Gasu Dziedzorm Tetteh
* **Student ID:** 22470300
* **Public Repository:** https://github.com/lichuser1/dcit201-assignment2-php-22470300

## Repository Structure


dcit201-assignment2-php-22470300/
├── Q1_Encapsulation/
│   ├── StudentRecord.php
│   └── test.php
├── Q2_Inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── Smartphone.php
│   └── test.php
├── Q3_Polymorphism/
│   ├── Network.php
│   ├── PaymentMethod.php
│   ├── MobileMoney.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransfer.php
│   ├── Checkout.php
│   └── test.php
├── Q4_Abstraction/
│   ├── Exportable.php
│   ├── Timestampable.php
│   ├── ReportExporter.php
│   ├── CsvExporter.php
│   ├── MarkdownExporter.php
│   ├── saveReport.php
│   └── test.php
└── README.md
```

## Question 1: Encapsulation (Student Academic Record)

### How to Run

```bash
cd Q1_Encapsulation
php test.php
```

> **Note:** Make sure `test.php` includes `require_once __DIR__ . '/StudentRecord.php';` so it runs cleanly standalone.

### Output

```text
Student: Ama Mensah (12345678)
DCIT 201 added: yes
DCIT 205 added: yes
Score above 100 rejected: yes
Duplicate course rejected: yes
Bad course code rejected: yes
Average: 78.25
DCIT 201 grade: A
DCIT 205 grade: B
Missing course grade: N/A
Empty name rejected: Student name cannot be empty.
Private scores access rejected: Cannot access private property StudentRecord::$scores
Readonly student ID change rejected: Cannot modify readonly property StudentRecord::$studentId
```

### In My README

**Difference between `private` and `readonly`, and why `$studentId` is `public readonly` while `$scores` is `private`:**

* `private` controls **visibility** (who can access a property). Only methods inside the declaring class can read or write a `private` property.
* `readonly` controls **mutability** (whether a property can be changed after initialization). Once a `readonly` property is assigned inside the constructor, any attempt to reassign it throws a PHP `Error`, even from inside the same class.
* `$studentId` is `public readonly` because external code should be able to **read** a student's ID directly without needing a getter, while PHP guarantees it can never be altered after the `StudentRecord` is created.
* `$scores` is `private` because it **must change** over time as new courses are added, but only through `addScore()`, which enforces course code formatting (`DCIT 201`), score range (`0–100`), and duplicate prevention. If `$scores` were public, outside code could insert invalid scores or overwrite existing ones directly.

## Question 2: Inheritance (Campus Shop Products)

### How to Run

```bash
cd Q2_Inheritance
php test.php
```

> **Note:** Make sure `test.php` includes `require_once` for `Product.php`, `FoodItem.php`, `ElectronicItem.php`, and `Smartphone.php`.

### Output

```text
Yoghurt (FD-010) - GHS 12.50 | Expires: 2025-01-10
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Wireless Earbuds (EL-020) - GHS 250.00 | Warranty: 12 months
Nova Smartphone (EL-030) - GHS 2400.00 | Warranty: 24 months | Storage: 256 GB
Yoghurt expired: yes
Rice expired: no
Phone after 10% discount: Nova Smartphone (EL-030) - GHS 2160.00 | Warranty: 24 months | Storage: 256 GB
SmartPhone is a Product: yes
SmartPhone parent class: ElectronicItem
SmartPhone is indirectly a Product: yes
```

### In My README

**Why `SmartPhone` can use `$this->name` but not `$this->sku`:**

* `$name` is declared `protected` in `Product`, so it is visible to `Product` and all of its subclasses (`ElectronicItem` and `SmartPhone`).
* `$sku` is declared `private` in `Product`, so it is scoped strictly to `Product` itself. Subclasses must read it via the inherited `getSku()` method instead of accessing `$this->sku` directly.

**Compiler/fatal error when overriding `getSku()` in `FoodItem`:**

```text
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line X
```

Because `getSku()` is declared `final` in `Product`, PHP forbids any subclass from overriding it. This guarantees that every product subclass always returns its true SKU unchanged.

## Question 3: Polymorphism (Checkout Payment Methods)

### How to Run

```bash
cd Q3_Polymorphism
php test.php
```

> **Note:** Make sure `test.php` includes `require_once` for `Network.php`, `PaymentMethod.php`, `Checkout.php`, and all four payment classes.

### Output

```text
Amount: GHS 200.00 | Method: Mobile Money (MTN) - 0245617890 | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 4491 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (Ecobank Ghana) | Fee: GHS 3.50 | Total: GHS 203.50
Total of all fees: GHS 10.50
Invalid mobile money number rejected: Mobile money number must be 10 digits and start with 0.
```

### In My README

**How `checkout()` gives a different result for each object without changing its code:**

`checkout(PaymentMethod $method, float $amount)` type-hints the `PaymentMethod` interface rather than any concrete class. At run time, PHP uses **polymorphism (dynamic dispatch)** to call the `getName()` and `getFee()` implementations belonging to whichever concrete object was passed in (`MobileMoney`, `CardPayment`, `CashPayment`, or `BankTransfer`).

**Adding a new payment type (e.g., a gift voucher):**

* **What to add:** Create a new class such as `GiftVoucher` that implements `PaymentMethod` and provides its own `getName()` and `getFee(float $amount)` methods.
* **What you do not need to change:** `checkout()`, the `PaymentMethod` interface, and the existing payment classes (`MobileMoney`, `CardPayment`, `CashPayment`, `BankTransfer`).

## Question 4: Abstraction (Report Exporters)

### How to Run

```bash
cd Q4_Abstraction
php test.php
```

> **Note:** Make sure `test.php` includes `require_once` for `Exportable.php`, `Timestampable.php`, `ReportExporter.php`, `CsvExporter.php`, `MarkdownExporter.php`, and `saveReport.php`.

### Output

```text
--- CSV EXPORT ---
"Student","Student ID","Score"
"Yaw Boateng","10934821","85"
"Akua Darko","10951204","73"
"Kwesi Nyarko","10967832","64"
Records: 3 | Generated on 2026-12-29
--- MARKDOWN EXPORT ---
# DCIT 201 Lab Scores

| Student | Student ID | Score |
| --- | --- | --- |
| Yaw Boateng | 10934821 | 85 |
| Akua Darko | 10951204 | 73 |
| Kwesi Nyarko | 10967832 | 64 |

---

Records: 3 | Generated on 2026-12-29
Saved CSV: Q4_Abstraction/output/lab_scores.csv
Saved Markdown: Q4_Abstraction/output/lab_scores.md
Abstract ReportExporter instantiation rejected: Cannot instantiate abstract class ReportExporter
```

### In My README

**Why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract`:**

This follows the **Template Method** pattern. `export()` is `final` so that the overall export sequence (build header from the first row's keys, format each row, append footer with record count and timestamp) is locked and cannot be broken by subclasses. `formatHeader()` and `formatRow()` are `abstract` because each output format (CSV vs. Markdown) must supply its own syntax for headers and rows.

**Comparison of the interface, abstract class, and trait:**

* **Interface (`Exportable`):** Defines the public contract (`export(array $rows): string` and `getFileExtension(): string`) that any exporter must satisfy so `saveReport()` can work with any of them interchangeably.
* **Abstract class (`ReportExporter`):** Holds shared state (`$title`, `$date`) and shared template logic (`export()` and `formatFooter()`), while leaving format-specific methods (`formatHeader()`, `formatRow()`) to concrete subclasses. It cannot be instantiated directly.
* **Trait (`Timestampable`):** Provides horizontal code reuse for a single focused behavior (`stamp(string $date): string`) without taking up the single inheritance slot of a class.

## AI Tool Usage Statement

Gemini was used to explain concepts.