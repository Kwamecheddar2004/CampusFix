# Individual Reflection
## CampusFix – Campus Maintenance and IT Fault Reporting & Management System

**Student Name:** Jehoshaphat Mensah Polley  
**Student ID:** 5240100410  
**Project Role:** Form Validation & Input Reliability Contributor  
**GitHub Account & Commits:** `@JEHOSHAPHAT9` (`jehoshaphatmensahpolley@gmail.com` — commit `006f316`: `"Add input validation functions for forms"`)

---

### 1. My Contribution to CampusFix
My contribution to **CampusFix** was writing the input validation functions for the system's forms (`includes/validation.php`, commit `006f316`: *"Add input validation functions for forms"*). These functions (`clean_input()`, `is_valid_email()`, `is_valid_phone()`, and `validate_fault_report()`) check the data a user enters into a form before it is processed or saved, so that empty, badly formatted, or unsuitable input is rejected with a clear message. This supports the system's security and reliability requirements and helps keep bad data out of the database.

### 2. Link to Course Unit 1: Software Engineering (`ICT353`)
This work links directly to requirements and quality assurance. Input validation is a non-functional requirement for reliability and security, and writing the checks as separate, reusable functions follows good design practice because every form can use the same code instead of repeating it. I also practised the team workflow of using Git and GitHub: I made a focused commit (`006f316`) with a clear message so my contribution can be traced in the project history.

### 3. Link to Course Unit 2: Visual Programming (`ICT351`)
In **Visual Programming**, we learned to validate user input and to use decision structures, such as checking that a value is present and within a valid range before using it. I applied the same ideas in PHP: test the input, show an error message if it fails, and continue only if it passes.

### 4. What I Learned, Challenges & Future Improvement
- **What I Learned:** I learned that validation should be done on the server and not only in the browser, because browser checks can be bypassed. I also learned that clear error messages make a system easier to use, and that working in a shared repository means keeping my changes small, well named, and consistent with my teammates' code.
- **Challenges:** The main challenge was adding my code to a project that teammates had already built, so I had to understand how the existing forms and files were organised before my functions could fit in. I overcame this by studying the existing code and testing my functions with different inputs.
- **What I Would Improve:** If I had more time, I would add automated tests for the validation functions (e.g., in `tests/test_runner.php`) and make sure every form in the system uses them consistently.
