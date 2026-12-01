# Individual Reflection

**Name:** Jehoshaphat Mensah Polley
**Student ID:** 5240100410
**GitHub:** JEHOSHAPHAT9
**Project:** CampusFix – Campus Maintenance and IT Fault Reporting System
**Course units:** ICT353 Software Engineering; ICT351 Visual Programming

## My Contribution
My contribution to CampusFix was writing the input validation functions for the system's forms (commit: "Add input validation functions for forms"). These functions check the data a user enters into a form before it is processed or saved, so that empty, badly formatted or unsuitable input is rejected with a clear message. This supports the system's security and reliability requirements and helps keep bad data out of the database.

## Link to ICT353: Software Engineering
This work links to requirements and quality assurance. Input validation is a non-functional requirement for reliability and security, and writing the checks as separate, reusable functions follows good design practice, because every form can use the same code instead of repeating it. I also practised the team workflow of using Git and GitHub: I made a focused commit with a clear message, so my contribution can be traced in the project history.

## Link to ICT351: Visual Programming
In Visual Programming we learned to validate user input and to use decision structures, such as checking that a value is present and within a valid range before using it. I applied the same ideas in PHP: test the input, show an error message if it fails, and continue only if it passes.

## What I Learned
I learned that validation should be done on the server and not only in the browser, because browser checks can be bypassed. I also learned that clear error messages make a system easier to use, and that working in a shared repository means keeping my changes small, well named and consistent with my teammates' code.

## Challenges
The main challenge was adding my code to a project that teammates had already built, so I had to understand how the existing forms and files were organised before my functions could fit in. I overcame this by studying the existing code and testing my functions with different inputs.

## What I Would Improve
If I had more time, I would add automated tests for the validation functions and make sure every form in the system uses them consistently.
