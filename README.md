# DCIT 201 Assignment 2: OOP Principles in PHP

- **Name:** Felix Opuni
- **Student ID:** 22460011
- **Repository:** https://github.com/felixopuni2743/dcit201-assignment2-php-22460011

## How to run

PHP 8.2 or later is recommended (tested on PHP 8.3). From the top folder of the repository:

```text
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1: Encapsulation

### Output

```text
Student: Felix Opuni (22460011)
Bad ID rejected: Student ID must be exactly 8 digits.
Empty name rejected: Name cannot be empty.

Adding scores
DCIT 201 with score 82.5: added
DCIT 203 with score 74: added
MATH 223 with score 47: added
DCIT 205 with score 120: rejected
DCIT 201 with score 90: rejected
dcit205 with score 60: rejected
Score for DCIT 201: 82.5
Courses recorded: 3

Average and grades
Average with no scores: 0
Average: 67.83
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: E
Grade for DCIT 299: N/A

Protected data
Access blocked: Cannot access private property StudentRecord::$scores
Change blocked: Cannot modify readonly property StudentRecord::$studentId
```

### Answer

The scores are kept in a `private` property, so code outside `StudentRecord` cannot read or change them directly. Scores can only be added through the class's method, which checks the rules first. That is why a score of 120 is rejected, a duplicate course is rejected, and an invalid course code like `dcit205` is rejected. If `$scores` were public, someone could add invalid scores or change existing scores directly and break the average and grades.

The student ID is `readonly`, so it is set once when the object is created and cannot be changed afterwards. This makes sense because a student's ID should stay the same. The constructor also validates the data, rejecting an ID that is not exactly 8 digits and an empty name, so an invalid `StudentRecord` cannot be created in the first place.

The difference is that `private` controls who can access a property, while `readonly` controls whether it can change after it is set. `$studentId` is public and readonly because other code needs to see it but must never change it. `$scores` is private because it must change as scores are added, but only through `addScore()`.

## Question 2: Inheritance

### Output

```text
Food items (checked on 2026-12-28)
Jasmine Rice 5kg (FD-001) - GHS 120.00 - expires 2027-08-31 [not expired]
Fresh Milk 1L (FD-002) - GHS 18.50 - expires 2026-12-20 [EXPIRED]

Electronics
Bluetooth Speaker (EL-001) - GHS 350.00 - 12 months warranty
Campus Phone X1 (SP-001) - GHS 2500.00 - 24 months warranty - 128GB storage

Phone after a 10% discount
Campus Phone X1 (SP-001) - GHS 2250.00 - 24 months warranty - 128GB storage

Class relationships
SmartPhone is an ElectronicItem: yes
SmartPhone is a Product: yes
SmartPhone is a FoodItem: no
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Answer

Error when `getSku()` is overridden in `FoodItem`:

```text
Fatal error: Cannot override final method Product::getSku() in C:\Users\HP\Desktop\capo1\dcit201-assignment2-php-22460011\q2-inheritance\FoodItem.php on line 21
```

The class hierarchy is:

```text
Product
├── FoodItem
└── ElectronicItem
    └── SmartPhone
```

The shared properties and methods are written once in `Product` and inherited by `FoodItem` and `ElectronicItem`, instead of being repeated in every class. Each subclass then adds only what is special about it, such as an expiry date for food, a warranty for electronics, and storage for a smartphone. `SmartPhone` extends `ElectronicItem`, so it is also a `Product` through inheritance, but it is not a `FoodItem`.

PHP gives the error above because `getSku()` is marked `final` in `Product`, and a `final` method cannot be overridden. A subclass can still call `getSku()`, but it cannot replace it with its own version. This makes sense for a SKU because it is the product's identity and should always return the real SKU the product was created with, not a fake one.

`SmartPhone` can use `$this->name` because it is `protected`, so subclasses can access it. It cannot use `$this->sku` because it is `private`, so only code inside `Product` can access it. `SmartPhone` has to call `getSku()` instead.

## Question 3: Polymorphism

### Output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Invalid number rejected: Phone number must be 10 digits starting with 0.
```

### Answer

Polymorphism is shown because the same payment code works with mobile money, card, cash and bank transfer objects, even though each one works out its fee and description differently. The calling code does not need separate `if` statements for each payment type. It calls the same methods on each object, and PHP runs the version belonging to that object's real class while the program is running.

That is why the same GHS 200.00 amount gives different fees: GHS 2.00 for mobile money, GHS 5.00 for card, GHS 0.00 for cash and GHS 3.50 for bank transfer. Adding a new payment method would only mean writing a new class with the same methods, without changing the code that loops through the payments and totals the fees.

For example, to support a gift voucher I would add a `GiftVoucher` class that implements `PaymentMethod`, with its own `getName()` and `getFee()`. I would not need to change `checkout()` or the existing payment classes.

## Question 4: Abstraction

### Output

```text
CSV export
Student,Lab,Score
Ama Mensah,Lab 1,85
Kofi Boateng,Lab 1,72
Esi Owusu,Lab 1,91
Records: 3 | Generated on 2026-12-28

Markdown export
# DCIT 201 Lab Scores

| Student | Lab | Score |
| --- | --- | --- |
| Ama Mensah | Lab 1 | 85 |
| Kofi Boateng | Lab 1 | 72 |
| Esi Owusu | Lab 1 | 91 |

Records: 3 | Generated on 2026-12-28

Saved files
output/lab-scores.csv
output/lab-scores.md

Abstract class test
Blocked: Cannot instantiate abstract class ReportExporter
```

### Answer

`ReportExporter` is abstract because a general exporter is not a complete thing on its own: it does not know whether the report should be CSV, Markdown or another format. Trying to create one directly is blocked with "Cannot instantiate abstract class ReportExporter". You have to create a concrete subclass, such as the CSV exporter or the Markdown exporter.

`export()` is `final` because every report must follow the same order: header, rows, then footer. `formatHeader()` and `formatRow()` are `abstract` because each format writes them differently, so every subclass must provide its own version. The rows are passed to `export()`, and `saveReport()` does the saving.

The interface `Exportable` says what an exporter must be able to do, so `saveReport()` can accept any exporter that implements `Exportable` without needing to know whether it is CSV, Markdown or another format. The trait provides shared code that the exporters can reuse, instead of repeating the same code in each exporter class. The abstract class, interface and trait work together: the interface sets the promise, the abstract class sets the fixed export order, and the trait shares common behaviour.

## AI statement

Yes, I used an AI tool: Claude, by Anthropic. Claude wrote the PHP classes and test programs and guided me step by step in PowerShell. I ran each program, checked its output against the requirements and made the commits. Claude also helped me prepare this README.
