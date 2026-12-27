# DCIT 201 Assignment 2: Object-Oriented PHP

**Name:** David Osei Effah  
**Student ID:** 22450107  
**Repository:** https://github.com/Dav-slip/dcit201-assignment2-php-22450107

PHP 8.1 or later is required.

## Question 1: Encapsulation

**Run:**

```
cd q1-encapsulation
php index.php
```

**Output:**

```text
Student: Ama Mensah (10987654)
Average with no scores: 0

Valid scores
DCIT 201, 85: accepted
DCIT 203, 72.5: accepted
MATH 223, 44: accepted

Invalid scores
DCIT 205, 105: rejected
DCIT 205, -1: rejected
DCIT 201 again: rejected
dcit201, 60: rejected

Courses: 3
Average: 67.17
DCIT 201 score: 85
DCIT 201 grade: A
DCIT 203 grade: B
MATH 223 grade: F
DCIT 205 grade: N/A

Things that should fail
Empty name: Name cannot be empty.
Short ID: Student ID must be exactly 8 digits.
Outside access: Cannot access private property StudentRecord::$scores
Change ID: Cannot modify readonly property StudentRecord::$studentId
```

**In your README:**

`private` controls **who** can access a property: only code inside the class. `readonly` controls **whether it can change**: it is set once and can never be changed again, even from inside the class.

`$studentId` is `public readonly` because other code needs to read it, but it must never change. `$scores` is `private` because no outside code should touch it directly, or it could add invalid or duplicate scores. All changes go through `addScore()`, which checks them. `$scores` cannot be `readonly` because it has to change each time a score is added.

## Question 2: Inheritance

**Run:**

```
cd q2-inheritance
php index.php
```

**Output:**

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-01-15
Electric Kettle (EL-001) - GHS 180.00, 12 months warranty
Galaxy A15 (PH-001) - GHS 2,000.00, 24 months warranty, 128GB storage

Expiry check on 2026-12-27
FD-001: not expired
FD-002: expired

After 10% discount
Galaxy A15 (PH-001) - GHS 1,800.00, 24 months warranty, 128GB storage
New price: 1,800.00

150% discount rejected: Discount must be from 0 to 100.

SmartPhone is a Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

**In your README:**

`$name` is `protected`, so `Product` and all its subclasses can use it. This includes `SmartPhone`, which inherits from `Product` through `ElectronicItem`. `$sku` is `private`, so only code written inside `Product` can use it. `SmartPhone` can still read it by calling the public method `getSku()`.

I added a `getSku()` method to `FoodItem` and ran a reduced copy of the two classes online and got this error:

```
Fatal error: Cannot override final method Product::getSku() in /home/user/scripts/code.php on line 19
```

`getSku()` is declared `final` in `Product`, which means no subclass may replace it. PHP stops with a fatal error before the program runs. This guarantees that every product returns its SKU in the same way.

## Question 3: Polymorphism

**Run:**

```
cd q3-polymorphism
php index.php
```

**Output:**

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

024123 rejected: Phone number must be 10 digits starting with 0.
2412345678 rejected: Phone number must be 10 digits starting with 0.
```

**In your README:**

`checkout()` accepts any object that implements `PaymentMethod`. It calls `getName()` and `getFee()`, and PHP runs the version belonging to the class of the object passed in. Each class has its own version, so the result differs although `checkout()` is the same.

To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod`, with its own `getName()` and `getFee()`, then include the file and create the object where it is used. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

**Run:**

```
cd q4-abstraction
php index.php
```

**Output:**

```text
Student ID,Name,Score
10987654,Ama Mensah,85
10987655,Kofi Boateng,72
10987656,Efua Owusu,64
Records: 3. Generated on 2026-12-27

Saved to output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10987654 | Ama Mensah | 85 |
| 10987655 | Kofi Boateng | 72 |
| 10987656 | Efua Owusu | 64 |

Records: 3. Generated on 2026-12-27

Saved to output/lab-scores.md

Rejected: Cannot instantiate abstract class ReportExporter
```

**In your README:**

`export()` is `final` because the order of the steps (header, rows, footer) must be the same for every report, so no subclass may change it. `formatHeader()` and `formatRow()` are `abstract` because CSV and Markdown format these differently, so each subclass must write its own.

- The **interface** `Exportable` says what an exporter must be able to do, with no code. `saveReport()` depends only on this.
- The **abstract class** `ReportExporter` holds the shared data and steps, and leaves the formatting to subclasses. It cannot be instantiated.
- The **trait** `Timestampable` is a reusable piece of code (`stamp()`) that any class can use, whether or not the classes are related.
