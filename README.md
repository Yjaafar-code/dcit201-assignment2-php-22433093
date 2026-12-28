# dcit201-assignment2-php-22433093
DCIT 201 Assignment 2 -- PHP OOP concepts: Encapsulation, Inheritance, Polymorphism, and Abstraction.

# DCIT 201 – Assignment 2 (PHP)

**Name:** Yasmin Jaafar  
**Student ID:** 22433093  
**Course:** DCIT 201 – Programming

**GitHub Repository:**  
https://github.com/Yjaafar-code/dcit201-assignment2-php-22433093

## Project Overview

This assignment demonstrates four important Object-Oriented Programming (OOP) concepts using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is organized in a separate folder and contains PHP files demonstrating the required concepts.

## Requirements

- PHP 8.1 or later
- Visual Studio Code or another code editor
- PHP installed and accessible from the terminal

## How to Run the Programs

Clone or download this repository.

Open the project folder in VS Code and use the terminal to navigate to the required question folder.

Run each program using:

```bash
php index.php
```

### Question 1: Encapsulation

**Folder:** `q1-encapsulation`

**Files:**
- `StudentRecord.php`
- `index.php`

**Description:**

This question demonstrates encapsulation using a `StudentRecord` class.

The class uses a public readonly student ID and private properties to protect student information and scores.

It includes:
- Validation of student IDs and names.
- Validation of course codes and scores.
- Prevention of duplicate course scores.
- Calculation of average scores.
- Grade assignment using a match expression.
- Testing of private and readonly property restrictions.

**Expected Output:**

The program displays successfully added scores, rejected invalid scores, the average score, course grades, and tests showing that private and readonly properties cannot be modified externally.

**In your README – Answers:**

**1. What is the difference between private and readonly?**

A private property can only be accessed directly inside the class where it is declared. A readonly property can be initialized once and cannot be reassigned after initialization.

**2. Why is studentId public readonly while scores is private?**

The student ID is public readonly because it needs to be accessible but should not be changed after creation. The scores property is private to prevent direct external modification and ensure that all scores pass through the validation methods.

### Question 2: Inheritance

**Folder:** `q2-inheritance`

**Files:**
- `Product.php`
- `FoodItem.php`
- `ElectronicItem.php`
- `SmartPhone.php`
- `index.php`

**Description:**

This question demonstrates inheritance using a parent `Product` class and child classes.

- `FoodItem` extends `Product` and includes expiry-date functionality.
- `ElectronicItem` extends `Product` and includes warranty information.
- `SmartPhone` extends `ElectronicItem` and adds storage information.

The program also demonstrates method overriding, inheritance checks, and applying discounts.

**How to Run:**

```bash
cd q2-inheritance
php index.php
```

**Expected Output:**

The program displays food items and their expiry status, electronic item details, smartphone details before and after a discount, and inheritance checks using `instanceof` and `get_parent_class()`.

**In your README – Answers:**

**1. What is the difference between protected and private properties?**

Protected properties can be accessed inside the class and its child classes. Private properties can only be accessed directly inside the class where they are declared.

**2. What happens if you try to override a final method?**

PHP produces an error because a final method cannot be overridden by a child class.

**Note:** The assignment specification describes `getSummary()` as final while also requiring child classes to override it. Since PHP does not allow a final method to be overridden, `getSummary()` was kept non-final to allow the required inheritance and method overriding demonstrations. The other required final getters remain final.

### Question 3: Polymorphism

**Folder:** `q3-polymorphism`

**Files:**
- `Network.php`
- `PaymentMethod.php`
- `MobileMoney.php`
- `CardPayment.php`
- `CashPayment.php`
- `BankTransfer.php`
- `checkout.php`
- `index.php`

**Description:**

This question demonstrates polymorphism using a `PaymentMethod` interface.

Different payment classes implement the same interface but calculate their transaction fees differently.

The payment methods include:
- Mobile Money – 1% fee.
- Card Payment – 2.5% fee.
- Cash – no transaction fee.
- Bank Transfer – fixed GHS 3.50 fee.

The checkout function accepts any object implementing the `PaymentMethod` interface.

**How to Run:**

```bash
cd q3-polymorphism
php index.php
```

**Expected Output:**

The program displays the payment method, original amount, transaction fee, and total amount for each payment method. It also displays the total fees and tests invalid mobile money numbers.

**In your README – Answers:**

**1. What is polymorphism?**

Polymorphism means that different classes can use the same interface or method names but provide different implementations or behaviours.

**2. How does the checkout function demonstrate polymorphism?**

All payment classes implement the `PaymentMethod` interface. The checkout function accepts the interface type and calls the same methods without needing to check which specific payment class is being used.

**3. How would you add a new payment method such as GiftVoucher?**

I would create a `GiftVoucher` class that implements the `PaymentMethod` interface and provides its own implementations of `getName()` and `getFee()`. It can then be added to the payment methods array without changing the checkout function.

### Question 4: Abstraction

**Folder:** `q4-abstraction`

**Files:**
- `Exportable.php`
- `Timestampable.php`
- `ReportExporter.php`
- `CsvExporter.php`
- `MarkdownExporter.php`
- `saveReport.php`
- `index.php`
- `output/lab_scores.csv`
- `output/lab_scores.md`

**Description:**

This question demonstrates abstraction using an interface, an abstract class, and a trait.

- `Exportable` defines the export methods that exporters must implement.
- `Timestampable` provides reusable timestamp functionality.
- `ReportExporter` is an abstract class that provides the common report-exporting process.
- `CsvExporter` generates CSV reports.
- `MarkdownExporter` generates Markdown reports.
- `saveReport()` saves the generated reports into the output folder.

The program exports student scores into CSV and Markdown formats and saves both files.

**How to Run:**

```bash
cd q4-abstraction
php index.php
```

**Expected Output:**

The program displays the CSV and Markdown reports, confirms that both files have been saved, and demonstrates that the abstract `ReportExporter` class cannot be instantiated directly.

The generated files are:

- `output/lab_scores.csv`
- `output/lab_scores.md`

**In your README – Answers:**

**1. Why is export() final while formatHeader(), formatRow(), and formatFooter() are abstract?**

The `export()` method is final to ensure that all exporters follow the same process when generating reports. It controls the overall workflow, including generating the header, formatting the rows, and adding the footer.

The `formatHeader()`, `formatRow()`, and `formatFooter()` methods are abstract because different exporters need different formatting. Each child class must implement these methods according to its own format.

**2. What is the difference between an interface, an abstract class, and a trait?**

- **Interface:** Defines a contract that specifies the methods a class must implement.
- **Abstract class:** Can contain properties, implemented methods, and abstract methods. It provides shared functionality for child classes.
- **Trait:** Allows methods to be reused in multiple classes without requiring inheritance.

In this assignment, the `Exportable` interface defines the export contract, the `ReportExporter` abstract class provides the shared export process, and the `Timestampable` trait provides reusable timestamp functionality.

## AI Usage Disclosure

I used ChatGPT as a learning and debugging assistant during this assignment. It helped me understand PHP concepts, explain errors, review my code, and troubleshoot problems. I wrote and implemented the assignment code myself and tested the programs to verify their functionality.

## Conclusion

This assignment helped me practise the four major Object-Oriented Programming concepts in PHP: encapsulation, inheritance, polymorphism, and abstraction. It also improved my understanding of classes, interfaces, abstract classes, traits, validation, and code organization.
