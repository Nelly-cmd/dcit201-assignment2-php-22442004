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