# DCIT 201 Assignment 2

Name: Alberta Abena Dentaa Owusu

Student ID: 22480142

Repository: https://github.com/AlbertaOwusu-22480142/dcit201-assignment2-php-22480142.git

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

## AI use

I used claude for grammer,fixing errors and understanding concepts.