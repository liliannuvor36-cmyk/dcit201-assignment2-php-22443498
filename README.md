# DCIT 201 – PHP Assignment 2

## Student Information

- **Name:** Lilian Nuvor
- **Student ID:** 22443498
- **Course:** DCIT 201
- **Assignment:** Assignment 2 – Object-Oriented Programming in PHP

## GitHub Repository

[Insert your public GitHub repository link here]

## Project Structure

The assignment is divided into four folders:

1. `q1-encapsulation` – Encapsulation
2. `q2-inheritance` – Inheritance
3. `q3-polymorphism` – Polymorphism
4. `q4-abstraction` – Abstraction

Each folder contains its PHP classes and an `index.php` test program.

## Requirements

- PHP 8.6.1
- Visual Studio Code
- PowerShell or another terminal

## How to Run the Programs

Open the terminal in the relevant question folder and run:

```powershell
php index.php
```

Alternatively, use the full PHP executable path if PHP is not added to the system PATH.

## Question 1: Encapsulation

The StudentRecord class demonstrates encapsulation by protecting student information and scores using private properties. A readonly student ID prevents the ID from being changed after initialization. Public methods allow controlled access to the student's scores and grades.

### Output

```text
Student ID: 22443498
Student Name: Lilian Nuvor

--- Adding Scores ---
bool(true)
bool(true)
bool(true)
Course count: 3
Average: 84.33

--- Grades ---
DCIT 201 Grade: A
DCIT 202 Grade: B+
Missing Course: N/A

--- Invalid Scores ---
bool(false)
bool(false)
bool(false)

--- Name Validation ---
Error: Name cannot be empty.
Current name: Lilian Nuvor

--- Encapsulation Tests ---
Private scores protected successfully.
Readonly student ID protected successfully.
```

## Question 2: Inheritance

The Product class serves as the parent class. FoodItem and ElectronicItem inherit from Product, while SmartPhone inherits from ElectronicItem. This demonstrates code reuse and the extension of parent class functionality.

### Output

```text
===== FOOD ITEMS =====
Product: Milk, SKU: FD001, Price: GHS 25, Expiry Date: 2026-12-20
Product: Bread, SKU: FD002, Price: GHS 15, Expiry Date: 2027-01-15
Milk expired: bool(true)
Bread expired: bool(false)

===== ELECTRONIC ITEM =====
Product: Laptop, SKU: EL001, Price: GHS 5500, Warranty: 24 months

===== SMARTPHONE =====
Product: Samsung Galaxy, SKU: SP001, Price: GHS 4500, Warranty: 24 months, Storage: 256GB

===== APPLY DISCOUNT =====
New phone price: GHS 4050
Product: Samsung Galaxy, SKU: SP001, Price: GHS 4050, Warranty: 24 months, Storage: 256GB

===== INHERITANCE TESTS =====
SmartPhone is a Product: bool(true)
SmartPhone parent class: ElectronicItem
ElectronicItem is a Product: bool(true)
```

### Questions and Answers

**1. Why can FoodItem access $this->name but not $this->sku?**

The name property is protected, so it can be accessed by the parent class and its child classes. The SKU property is private, so it can only be accessed directly within the Product class.

**2. What happens if a child class tries to override getSku()?**

PHP produces a fatal error because getSku() is declared final in the parent class. Final methods cannot be overridden by child classes.

## Question 3: Polymorphism

The PaymentMethod interface defines a common contract for different payment methods. MobileMoney, CardPayment, CashPayment and BankTransfer implement the interface. The checkout function accepts any object implementing PaymentMethod.

### Output

```text
===== PAYMENT CHECKOUT =====
Payment Method: Mobile Money (MTN)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00
---------------------------
Payment Method: Card ending in 3456
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00
---------------------------
Payment Method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00
---------------------------
Payment Method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50
---------------------------
Total Fees: GHS 10.50

===== INVALID MOBILE MONEY TEST =====
Error: Phone number must contain 10 digits and start with 0.
```

### Questions and Answers

**1. How does the checkout function achieve polymorphism?**

The checkout function accepts the PaymentMethod interface rather than a specific payment class. This allows different payment objects to be processed through the same function while each object provides its own implementation.

**2. How can a new VoucherPayment class be added without modifying checkout()?**

A VoucherPayment class can implement the PaymentMethod interface and define its own getName() and getFee() methods. It can then be passed directly to checkout() without changing the existing function.

## Question 4: Abstraction

The Exportable interface defines the export contract. The abstract ReportExporter class provides shared functionality, while CsvExporter and MarkdownExporter implement their own formatting methods. The Timestampable trait provides reusable timestamp functionality.

### Output

```text
===== CSV REPORT =====
Student ID,Name,Score
22443498,Lilian Nuvor,85
22443499,Ama Mensah,78
22443500,John Smith,92

Total Records: 3
Generated on 2026-12-28

===== MARKDOWN REPORT =====
# Student Report

| Student ID | Name | Score |
| --- | --- | --- |
| 22443498 | Lilian Nuvor | 85 |
| 22443499 | Ama Mensah | 78 |
| 22443500 | John Smith | 92 |

Total Records: 3
Generated on 2026-12-28

===== SAVING REPORTS =====
CSV saved to: output/student-report.csv
Markdown saved to: output/student-report.md

===== ABSTRACTION TEST =====
Abstract class cannot be instantiated directly.
```

### Questions and Answers

**1. Why is the export() method declared final?**

The export() method is final to protect the common export workflow and prevent child classes from changing its implementation. Child classes only customize the formatting methods.

**2. Why are formatHeader() and formatRow() abstract?**

They are abstract because different exporters need different formatting. Each concrete exporter must provide its own implementation.

**3. What is the difference between an interface, abstract class and trait?**

- An interface defines methods that implementing classes must provide.
- An abstract class can contain both implemented and abstract methods, as well as properties.
- A trait allows reusable methods to be shared across different classes.

## AI Use Disclosure

AI assistance was used to support code development, explain object-oriented programming concepts, identify errors and assist with documentation. The code was tested using PHP.

## Conclusion

This assignment demonstrates the four major object-oriented programming principles in PHP: encapsulation, inheritance, polymorphism and abstraction.