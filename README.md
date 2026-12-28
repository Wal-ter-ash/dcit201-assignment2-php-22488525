# DCIT 201 Assignment 2 – Object-Oriented Programming in PHP

## Student Information

- **Name:** Walter Oliver Quarshie
- **Student ID:** 22488525
- **Course:** DCIT 201 – Programming I
- **Programming Language:** PHP

## GitHub Repository

[View my GitHub Repository](https://github.com/Wal-ter-ash/dcit201-assignment2-php-22488525)

The repository contains my solutions to the four questions in this assignment. Each question is stored in a separate folder.

## Project Structure

| Folder | Files | Description |
|---|---|---|
| `q1-encapsulation` | `StudentRecord.php`, `index.php` | Demonstrates encapsulation using a student academic record. |
| `q2-inheritance` | `Product.php`, `FoodItem.php`, `ElectronicItem.php`, `SmartPhone.php`, `index.php` | Demonstrates inheritance using a campus shop product system. |
| `q3-polymorphism` | `Network.php`, `PaymentMethod.php`, `MobileMoney.php`, `CardPayment.php`, `CashPayment.php`, `BankTransfer.php`, `Checkout.php`, `index.php` | Demonstrates polymorphism using different payment methods. |
| `q4-abstraction` | `Exportable.php`, `Timestampable.php`, `ReportExporter.php`, `CsvExporter.php`, `MarkdownExporter.php`, `saveReport.php`, `index.php` | Demonstrates abstraction using a report exporting system. |

The `q4-abstraction` folder also contains an `output` folder with the generated CSV and Markdown reports.

---

# Question 1 – Encapsulation

## Description

This question involved creating a `StudentRecord` class to manage students' academic records.

The class uses encapsulation to protect student information and control how scores are added and accessed.

The implementation includes:

- A public readonly student ID.
- A private student name and scores array.
- Methods for adding and retrieving scores.
- Validation to reject invalid scores and duplicate course codes.
- Calculation of the average score.
- A grading system based on the student's score.

## How to Run

Open PowerShell from the main project folder and navigate to the question folder:

```powershell
cd .\q1-encapsulation
```

Run the program:

```powershell
php .\index.php
```

## Output

```text
Student: Walter Oliver Quarshie (22488525)
Average with no scores: 0

--- Valid scores ---
DCIT 201 with score 85: added
DCIT 203 with score 72.5: added
MATH 223 with score 64: added

--- Invalid scores ---
DCIT 205 with score 105: rejected
DCIT 205 with score -5: rejected
DCIT 201 with score 90: rejected
dcit201 with score 70: rejected

--- Results ---
Score for DCIT 201: 85
Courses: 3
Average: 73.83
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: C
Grade for STAT 111: N/A

--- Expected Failures ---
Bad ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Reading scores: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
```

## Questions and Answers

**1. What is the difference between private and readonly?**

`private` controls who can access a property. Only code inside the class can access it directly. `readonly` means a property can be assigned once and cannot be changed afterwards.

**2. Why is the scores array private?**

The scores array is private to prevent other parts of the program from changing student scores directly. It can only be accessed through the methods provided by the class, so every new score is checked by `addScore()`. It is not readonly because the class has to keep adding scores to it.

**3. Why is studentId public readonly?**

The student ID is public readonly because it should be accessible from outside the class but should not be changed after the object has been created.

---

# Question 2 – Inheritance

## Description

This question involved creating a product system for a campus shop using inheritance.

A parent class called `Product` contains common properties and methods shared by different products.

The child classes are:

- `FoodItem`
- `ElectronicItem`
- `SmartPhone`

Each child class inherits properties and methods from its parent class and adds its own features.

The program also demonstrates method overriding, expiry date checking and product discounts.

## How to Run

From the main project folder, navigate to the question folder:

```powershell
cd .\q2-inheritance
```

Run:

```powershell
php .\index.php
```

## Output

```text
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50, expires 2026-01-15
Electric Kettle (EL-001) - GHS 150.00, warranty 12 months
Galaxy A15 (PH-001) - GHS 1,800.00, warranty 24 months, storage 128GB

--- Expiry check ---
FD-001 on 2026-12-26: not expired
FD-002 on 2026-12-26: expired

--- 10% discount on the phone ---
Galaxy A15 (PH-001) - GHS 1,620.00, warranty 24 months, storage 128GB
New price: GHS 1,620.00

--- Inheritance check ---
Phone is a Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

--- Expected Failures ---
Bad discount: Discount must be between 0 and 100.
Bad date: Expiry date must be in Y-m-d format.
```

## Questions and Answers

**1. Why can SmartPhone access `$this->name` but not `$this->sku`?**

The name property is protected, so it can be accessed inside the parent class and its child classes.

The SKU property is private, so it can only be accessed directly inside the `Product` class where it was declared. A child class can retrieve it through the public `getSku()` method.

**2. What happens if FoodItem tries to override getSku()?**

PHP produces this error:

```text
PHP Fatal error: Cannot override final method Product::getSku() in FoodItem.php
```

This happens because `getSku()` was declared as a final method in the parent class. A final method cannot be overridden by a child class.

This helps prevent important methods from being changed in child classes.

---

# Question 3 – Polymorphism

## Description

This question involved implementing different payment methods using polymorphism.

An interface called `PaymentMethod` defines the methods that every payment class must implement.

The payment methods include:

- Mobile Money
- Card Payment
- Cash Payment
- Bank Transfer

Each payment method calculates its transaction fee differently.

The `checkout()` function accepts any object that implements the `PaymentMethod` interface. It can therefore work with different payment types without checking their individual classes.

## How to Run

From the main project folder, navigate to the question folder:

```powershell
cd .\q3-polymorphism
```

Run:

```powershell
php .\index.php
```

## Output

```text
--- Checkout ---
Amount: GHS 200.00 | Method: Mobile Money (MTN 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- Expected Failures ---
024123: Phone number must be 10 digits starting with 0.
2412345678: Phone number must be 10 digits starting with 0.
```

## Questions and Answers

**1. How does checkout() return different results without changing its code?**

The checkout function accepts an object that implements the `PaymentMethod` interface.

Each payment class provides its own implementation of `getName()` and `getFee()`. When checkout calls these methods, PHP uses the implementation belonging to the object passed to it.

This is an example of polymorphism because the same function can work with different payment methods.

**2. How would you add a GiftVoucher payment method?**

I would create a new class called `GiftVoucher` that implements the `PaymentMethod` interface.

The class would provide its own `getName()` and `getFee()` methods. The checkout function would not need to be changed because it already accepts any object that implements the interface.

---

# Question 4 – Abstraction

## Description

This question involved creating a report exporting system using abstraction.

The implementation uses:

- An `Exportable` interface to define the methods required by exporters.
- A `Timestampable` trait to provide a reusable timestamp method.
- An abstract `ReportExporter` class to provide the common export process.
- A `CsvExporter` class to generate CSV reports.
- A `MarkdownExporter` class to generate Markdown reports.
- A `saveReport()` function to save generated reports into an output folder.

The `export()` method in `ReportExporter` is final, meaning child classes cannot override the main export process. Instead, they provide their own implementations of the formatting methods.

## How to Run

From the main project folder, navigate to the question folder:

```powershell
cd .\q4-abstraction
```

Run:

```powershell
php .\index.php
```

## Output

```text
--- csv export ---
Student ID,Name,Score
22488525,Walter Quarshie,85
10000001,Kwame Darlington,72
10000002,Prince Boateng,64
Records: 3. Generated on 2026-12-27
Saved to output/lab-scores.csv

--- md export ---
# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 22488525 | Walter Quarshie | 85 |
| 10000001 | Kwame Darlington | 72 |
| 10000002 | Prince Boateng | 64 |

Records: 3. Generated on 2026-12-27
Saved to output/lab-scores.md

--- Expected Failures ---
Cannot instantiate abstract class ReportExporter
There are no rows to export.
```

## Questions and Answers

**1. Why is the export() method final while formatHeader() and formatRow() are abstract?**

The export() method is final to ensure that the main exporting process remains the same for all report types.

The formatHeader() and formatRow() methods allow different exporters to provide their own formatting. For example, CSV uses commas while Markdown uses tables.

**2. What is the difference between an interface, an abstract class and a trait?**

- An interface defines methods that a class must implement.
- An abstract class provides a common structure and can contain both implemented and abstract methods. It cannot be instantiated directly.
- A trait allows methods to be reused in different classes without using inheritance.

---

# AI Usage Statement

I used Claude and ChatGPT while working on this assignment. Both tools provided code examples that helped me understand what I needed to do and how to approach the questions. I also used some of the code they provided. They helped me understand the PHP concepts and work through errors I encountered during coding. Both tools also assisted me in drafting and organising this README file. I ran the programs to check that they worked as expected.

---

## Conclusion

This assignment helped me understand how object-oriented programming works in PHP. I was able to practise using classes, objects, encapsulation, inheritance, polymorphism and abstraction.

Working through the four questions also helped me understand how these concepts can be applied when developing programs that are organised, reusable and easier to maintain.