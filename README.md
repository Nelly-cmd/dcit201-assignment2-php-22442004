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