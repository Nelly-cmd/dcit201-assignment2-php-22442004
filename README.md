# dcit201-assignment2-php-22442004
# Name: Nelson Amoako Yeboah 
# ID: 22442004
### Question 1 (Encapsulation)
Add DCIT 201 (84.5): true
Add DCIT 203 (76): true
Add MATH 223 (68): true
Add score above 100 (105): false
Add duplicate DCIT 201: false
Add badly formatted code (dcit201): false

Course count: 3
Average: 76.17
Grade DCIT 201: A
Grade DCIT 203: B+
Grade MATH 223: C+
Grade DCIT 999 (not added): N/A

Caught empty name: Name cannot be empty.
Caught direct $scores access: Cannot access private property StudentRecord::$scores
Caught $studentId modification: Cannot modify readonly property StudentRecord::$studentId
Difference between private and readonly:
private hides a property so only methods inside the class can read or write it, while readonly allows a property to be read from anywhere if public but prevents it from being changed after initialization. $studentId is public readonly because other code needs to read a student's ID without ever altering it; $scores is private because scores must be validated and added only through addScore().
### Question 2 (Inheritance)
--- Product Summaries ---
Milk 1L (FD-001) - GHS 25.00 | Expires: 2026-11-15
Jasmine Rice 5kg (FD-002) - GHS 120.00 | Expires: 2027-06-30
Binatone Blender (EL-010) - GHS 350.00 | Warranty: 12 months
Samsung Galaxy A15 (SP-101) - GHS 2200.00 | Warranty: 24 months | Storage: 128GB

--- Expiry Checks (Today: 2026-12-28) ---
Milk expired? Yes
Rice expired? No

--- Discount on SmartPhone (10%) ---
Samsung Galaxy A15 (SP-101) - GHS 1980.00 | Warranty: 24 months | Storage: 128GB

--- Inheritance Checks ---
SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
 Fatal error: Cannot override final method Product::getSku()
 Explanations: 
 $this->name vs $this->sku: $name is protected in Product, so subclasses like ElectronicItem and SmartPhone can access it directly. $sku is private, so it is visible only inside Product itself.
Why getSku() failed to override: getSku() is marked final in Product, which stops subclasses from redefining it and guarantees a product's SKU cannot be altered by inheritance.

### Question 3 (Polymorphism)
--- Checkout Summary (GHS 200.00 each) ---
Amount: GHS 200.00 | Method: Mobile Money (MTN - 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card (**** 4242) | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Caught invalid MoMo number: Phone number must be 10 digits starting with 0.
How checkout() gives different results: checkout() type-hints the PaymentMethod interface, not any concrete class. At runtime, PHP uses polymorphism (dynamic dispatch) to call the getName() and getFee() implementation belonging to whichever object was passed in.
Adding a new payment type (e.g., gift voucher): You only need to add a new class (like GiftVoucher implements PaymentMethod) that implements getName() and getFee(). You do not need to change PaymentMethod.php or the checkout() function at all.

### Question 4 (Abstraction)
--- CSV Export ---
StudentID,Name,Score
22442001,Ama Mensah,84
22442002,Kwame Boateng,76
22442004,Nelson Yeboah,91
Total records: 3 | Generated on 2026-12-28

--- Markdown Export ---
# DCIT 201 Lab Scores

| StudentID | Name | Score |
| --- | --- | --- |
| 22442001 | Ama Mensah | 84 |
| 22442002 | Kwame Boateng | 76 |
| 22442004 | Nelson Yeboah | 91 |
Total records: 3 | Generated on 2026-12-28

Saved CSV to: C:\Users\nelso\Desktop\dcit201-assignment2-php-22442004\q4-abstraction/output/lab_scores.csv
Saved Markdown to: C:\Users\nelso\Desktop\dcit201-assignment2-php-22442004\q4-abstraction/output/lab_scores.md

Caught abstract instantiation error: Cannot instantiate abstract class ReportExporter

Why export() is final while formatHeader() and formatRow() are abstract: export() is final so the overall report structure (header → rows → footer) is locked in and cannot be accidentally broken or reordered by subclasses. formatHeader() and formatRow() are abstract because each exporter (CSV vs. Markdown) must provide its own formatting rules.

Interface vs. Abstract Class vs. Trait:

Interface (Exportable) defines a contract—what any exporter must be able to do (export(), getFileExtension()).

Abstract class (ReportExporter) shares common state ($title, $date) and the reusable template workflow (export(), formatFooter()).

Trait (Timestampable) provides reusable helper behavior (stamp()) that can be mixed into classes without forcing inheritance.
## AI Tool Usage Statement
I used Gemini (Google's AI assistant) to help break down the assignment requirements, understand Git/GitHub and command-line workflows, troubleshoot VS Code PHP language server errors, and review my PHP code and terminal outputs for correctness. All code was compiled, tested, and verified on my own computer, and I can explain every line during the lab demo.