# DCIT 201 Assignment 2

Name: Alberta Abena Dentaa Owusu

Student ID: 22480142

Repository: https://github.com/AlbertaOwusu-22480142/dcit201-assignment2-php-22480142

## How to run

Question 1:

    cd q1-encapsulation
    php index.php

## Question 1: Encapsulation

### Output

```
Valid scores
bool(true)
bool(true)
bool(true)
Rejected scores
bool(false)
bool(false)
bool(false)
Courses: 3
Average: 59.67
DCIT 201: F
DCIT 203: B+
MATH 223: C+
DCIT 207: N/A
Name cannot be empty
Cannot access private property StudentRecord::$scores
Cannot modify readonly property StudentRecord::$studentId
Name: Abena Owusu
DCIT 203 score: 78
bool(false)
ID must be 8 digits
```

### private and readonly

`private` controls who can access a property: only code inside the class can read or change it. `readonly` controls changing: once the value is set, it can't be changed.

`$studentId` is public and readonly because other code needs to see the ID, but nobody should change it after the record is created. `$scores` is private because scores must only be added through `addScore()`, which checks them first. It can't be readonly because new scores are added over time.

## Question 2: Inheritance

Run:

    cd q2-inheritance
    php index.php

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 - Expires: 2026-11-15
Samsung TV (EL-001) - GHS 3,500.00 - Warranty: 24 months
Tecno Spark (PH-001) - GHS 1,500.00 - Warranty: 12 months - Storage: 128GB
Is rice expired?
bool(false)
Is milk expired?
bool(true)
After 10% discount
Tecno Spark (PH-001) - GHS 1,350.00 - Warranty: 12 months - Storage: 128GB
Is the phone a Product?
bool(true)
ElectronicItem
Product
```

### $this->name and $this->sku

`SmartPhone` can use `$this->name` because it is `protected`, so subclasses can access it. It can't use `$this->sku` because it is `private`, so only code inside `Product` can access it. `SmartPhone` can still get the SKU with `getSku()`.

### Overriding getSku()

```
Fatal error: Cannot override final method Product::getSku()
```

`getSku()` is declared `final` in `Product`, so no subclass can override it. PHP stops the program with a fatal error.

## Question 3: Polymorphism

Run:

    cd q3-polymorphism
    php index.php

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Phone number must be 10 digits
```

### How checkout() works

`checkout()` accepts any object that implements `PaymentMethod`. It calls `getName()` and `getFee()`, and PHP runs the version belonging to that object's class. So the results differ although the function never changes.

To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod`, with its own `getName()` and `getFee()`, and load it where it is used. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

Run:

    cd q4-abstraction
    php index.php

### Output

```
Name,ID,Score
Ama,11111111,85
Kofi,22222222,72
Esi,33333333,64
Records: 3
Generated on 2026-12-29

# Lab Scores

| Name | ID | Score |
| --- | --- | --- |
| Ama | 11111111 | 85 |
| Kofi | 22222222 | 72 |
| Esi | 33333333 | 64 |

Records: 3
Generated on 2026-12-29

Saved: output/lab-scores.csv
Saved: output/lab-scores.md
Cannot instantiate abstract class ReportExporter
```

### final and abstract

`export()` is `final` because the steps (header, rows, footer) must be the same for every report, so subclasses can't change them. `formatHeader()` and `formatRow()` are `abstract` because each format is different, so every subclass must write its own.

### Interface, abstract class and trait

The interface `Exportable` lists the methods an exporter must have. The abstract class `ReportExporter` holds the shared code and steps, and can't be created on its own. The trait `Timestampable` is a reusable method, `stamp()`, that any class can use.

## AI use

I used claude for grammer,fixing errors and understanding concepts in Q1,Q2, Q3,Q4.