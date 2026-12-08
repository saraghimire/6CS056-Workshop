# Workshop 4 – Testing Report

## 1. Introduction

The purpose of this testing report is to document the testing carried out for Workshop 4. The application implements user authentication, role-based access control, course ownership and shared student management.

## 2. Testing Environment

- Framework: Laravel
- Language: PHP
- Database: Configured project database
- Development environment: macOS
- Version control: Git and GitHub
- Branch: Workshop4

## 3. Manual Testing

| ID | Test case | Expected result | Actual result |
|---|---|---|---|
| M01 | Register a new user | Account is created and user is logged in | Passed |
| M02 | Check newly registered user's role | Role defaults to user | Passed |
| M03 | Check stored password | Password is stored as a hash | Passed |
| M04 | Log in as admin | Admin can access the application | Passed |
| M05 | Seed admin account | Admin account is created with admin role | Passed |
| M06 | Create a course as admin | Course is created and associated with admin | Passed |
| M07 | Create a course as regular user | Course is associated with the logged-in user | Passed |
| M08 | View courses as regular user | User sees only their own courses | Passed |
| M09 | View courses as admin | Admin sees courses belonging to all users | Passed |
| M10 | Access another user's course | Access is denied with HTTP 403 | Passed |
| M11 | Edit and update another user's course as admin | Admin can manage the course | Passed |
| M12 | Delete another user's course as admin | Course is deleted successfully | Passed |
| M13 | Manage shared student records | Student records are accessible through the shared student functionality | Passed |

## 4. Automated Testing

The command `php artisan test` was executed.

Results:

- Total tests: 40
- Passed: 33
- Failed: 7

The 33 passing tests include unit tests, email verification, password reset, dashboard, profile and security tests.

## 5. Analysis of Failed Tests

The seven failures were identified in the existing Laravel authentication test suite.

The failures relate to:

- Expected route names such as `login.store` and `register.store`, which are not used by the custom authentication routes.
- Different expected redirect destinations for login, registration and logout.
- Fortify two-factor authentication behaviour, which is not implemented in the custom Workshop 4 authentication controller.
- The existing rate-limiting test, which also uses the expected Fortify route name.

These tests reflect differences between the original Laravel/Fortify starter-kit implementation and the custom authentication implementation. They should not be interpreted as proof that all custom authentication functionality is failing. Manual login, registration and logout checks were carried out separately.

## 6. Conclusion

Manual testing confirmed the main Workshop 4 requirements, including registration, password hashing, default user roles, admin seeding, course ownership, user-specific course visibility and admin access to all courses.

The automated test suite reported 33 passing tests and 7 failures related to differences between the existing Fortify tests and the custom authentication implementation.

The application was also committed and pushed to the `Workshop4` branch of the GitHub repository.

## 7. GitHub Repository

Repository: https://github.com/saraghimire/6CS056-Workshop

Branch: Workshop4

Commit: 86dfc44
