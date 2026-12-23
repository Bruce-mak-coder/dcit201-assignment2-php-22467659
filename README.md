# DCIT 201: Programming I, Assignment 2

**Name:** JULIUS ASAMOAH DARKO  
**Student ID:** 22467659  
**Repository:** https://github.com/Bruce-mak-coder/dcit201-assignment2-php-22467659

## How to run

PHP 8.1 or later is needed. From the top folder of the repository:

```
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

You can also go into a question's folder and run `php index.php`.

## Question 1: Encapsulation

### Output

```
Record: 10012345, Ama Mensah
Average with no scores: 0

--- Valid scores ---
addScore('DCIT 201', 85): added
addScore('MATH 121', 76.5): added
addScore('UGRC 110', 44): added

--- Invalid scores ---
addScore('DCIT 203', 105): rejected
addScore('DCIT 205', -1): rejected
addScore('DCIT 201', 60): rejected
addScore('dcit201', 60): rejected

--- Results ---
Courses: 3
Score for DCIT 201: 85
Average: 68.5
Grade for DCIT 201: A
Grade for MATH 121: B+
Grade for UGRC 110: F
Grade for STAT 111: N/A

--- Protection ---
New name: Ama Serwaa Mensah
Bad ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Outside access: Cannot access private property StudentRecord::$scores
Change ID: Cannot modify readonly property StudentRecord::$studentId
```

### private and readonly

`private` controls **who** can use a property: only code inside the class that declares it can read or change it. `readonly` controls **how many times** it can be written: it is set once, from inside the class, and can never be changed after that, not even by the class itself.

`$studentId` is `public readonly` because other code needs to read the ID, and reading it is harmless, but nobody should be able to change it. `$scores` is `private` because the class must be able to change it when a course is added (so it cannot be readonly), while outside code must not, or it could skip the checks in `addScore()` and store a score such as 150 or the same course under a bad code.

## Question 2: Inheritance

### Output

```
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-08-31
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-12-01
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 2,500.00, 24-month warranty, 128GB storage

--- Expiry check on 2026-12-24 ---
FD-001: not expired
FD-002: expired

--- 10% discount on the phone ---
Galaxy A15 (PH-001) - GHS 2,250.00, 24-month warranty, 128GB storage
New price: 2250
150% discount: Discount must be between 0 and 100.
Bad date: Invalid date: 31/12/2026. Use Y-m-d.

--- Family tree ---
SmartPhone instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### $name and $sku

`$name` is `protected`, so it can be used in `Product` and in every class that inherits from it, including `SmartPhone`, which is two levels down. `$sku` is `private`, so only code written inside `Product` can use it. A `SmartPhone` object still holds a SKU, but its own code cannot reach it as `$this->sku`; PHP would warn that the property is undefined. It gets the value through the public method `getSku()`.

### Overriding getSku()

I added a `getSku()` method to `FoodItem` and PHP stopped with this error (folder path shortened):

```
PHP Fatal error:  Cannot override final method Product::getSku() in q2-inheritance/FoodItem.php on line 28
```

`getSku()` is declared `final` in `Product`, which forbids any subclass from replacing it. The error is raised when PHP builds the `FoodItem` class, so the program does not run even if the new method is never called. I removed the method afterwards.

### A note on final

The question can be read as making `getSummary()` final too, but then `FoodItem` could not override it as requirement 3 asks. So `getSku()`, `getPrice()` and `applyDiscount()` are final, and `getSummary()` is not.

## Question 3: Polymorphism

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total of all fees: GHS 10.50

--- Invalid mobile money numbers ---
12345 rejected: Phone number must be 10 digits starting with 0.
1241234567 rejected: Phone number must be 10 digits starting with 0.
02412345678 rejected: Phone number must be 10 digits starting with 0.
```

### How checkout() works

`checkout()` only knows that it receives a `PaymentMethod`, so it knows the object has `getName()` and `getFee()`. When it calls them, PHP runs the version belonging to the class of the object actually passed in. The same line `$method->getFee($amount)` therefore takes 1% for mobile money, 2.5% for a card, nothing for cash and GHS 3.50 for a bank transfer.

To add a gift voucher I would write one new class, for example `GiftVoucher implements PaymentMethod`, with `getName()` and `getFee()`, then load it and create an object where it is used. I would not change `checkout()`, the interface or any of the four existing classes.

## Question 4: Abstraction

### Output

```
--- csv ---
Student ID,Name,Score
10012345,Ama Mensah,85
10012346,Kofi Boateng,72
10012347,"Owusu, Yaw",64
Records: 3 | Generated on 2026-12-24
Saved to output/lab-scores.csv

--- md ---
# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10012345 | Ama Mensah | 85 |
| 10012346 | Kofi Boateng | 72 |
| 10012347 | Owusu, Yaw | 64 |

Records: 3 | Generated on 2026-12-24
Saved to output/lab-scores.md

--- Cases that should fail ---
Cannot instantiate abstract class ReportExporter
There are no rows to export.
```

The saved files are in `q4-abstraction/output/`.

### Why export() is final and the format methods are abstract

`export()` holds the steps that every report must follow: header, then rows, then footer. Making it `final` stops a subclass from changing that order or leaving a step out. `formatHeader()` and `formatRow()` are the parts that differ between formats, so they are `abstract`: the parent cannot write them, and every concrete exporter is forced to.

### Interface, abstract class and trait

- **Interface (`Exportable`)** states what an exporter can do, with no code. `saveReport()` depends only on this, so it would accept any class that implements it, even one unrelated to `ReportExporter`.
- **Abstract class (`ReportExporter`)** is a partly finished exporter. It holds shared data (title and date) and shared code (`export()`, `formatFooter()`), and leaves the format-specific methods to its children. It cannot be instantiated.
- **Trait (`Timestampable`)** is a reusable piece of code that is copied into any class that uses it. It gives `stamp()` without being a parent class, so an unrelated class such as a receipt could use it too.

## Use of AI

NO AI tool was used