![Login flow diagram](pep-talk-one.png)

# DEVELOPER PEP-TALK 
 ### If you were to design the Login Authentication for the **Pastor Christ** Digital Library, how would you approach it ?

 

 ### My Point of View:
 I’d break my approach into four system-level considerations:
 1.	Security
 2.	Scalability
 3.	Flexibility
 4.	User Experience



---


1)	**Security:** From a security standpoint, I’d focus on things like:
-	CSRF protection to prevent request forgery.

- 	Entity-level constraints (such as mapping and uniqueness) rather than relying only on the Symfony Form layer. This ensures data integrity even outside the form flow.

- 	Silent IP tracking, allowing limits or constraints if a single IP creates an unusual number of accounts. This helps reduce abuse without affecting the user experience.


---


2)	**Scalability:** From the video explanation, the login flow is straightforward. Once a user logs in successfully, they are redirected directly to the dashboard.
However, when thinking about scalability, I assume future requirements may change. For instance, a client or team lead might later decide that a security alert should be sent whenever a user logs in. 

    Another possible requirement could be adding an OTP step, where after a successful login the user is redirected to a page to enter a verification code before gaining access to the dashboard.

    With these possibilities in mind, I would avoid relying completely on Symfony’s built in login authentication. Instead, I would implement a custom authentication flow that I have full control over.


    By doing this, I can easily extend the login process with additional features like login alerts or OTP verification without having to refactor or rewrite existing code. 
    
    The idea is to keep the initial design simple while intentionally leaving room for the system to scale as requirements evolve.



---

3)	**Flexibility:** For flexibility, I would introduce OAuth 2 login alongside the regular authentication flow. This gives users alternative ways to sign in and makes the system easier to extend in the future.

    I would also add simple navigation options that allow users to easily move back to the registration page or return to the homepage without friction.

    Another key area of flexibility is how the system handles form validation. Users should not have to fill out an entire form and submit it, only to discover that a username or email address has already been taken. Instead, once the user starts typing into any field that is meant to be unique, the system should immediately check whether that value already exists and notify the user in real time.

    The same applies to input constraints. For example, if a username is not allowed to contain numbers, the system should immediately display an error as soon as the user violates that rule while typing. This way, users are informed early that something is wrong, rather than being forced through a frustrating submission process before discovering the issue.


    Overall, this approach improves adaptability while reducing user frustration and unnecessary form errors. 

---

4)	**User Experience:** From a user experience perspective, the goal is to reduce friction and uncertainty during the authentication process.

    Features like real time validation, immediate feedback on input errors, and clear navigation options are not just flexibility decisions, they directly affect how users feel while interacting with the system. When users are informed early that an email already exists or that a username violates a constraint, they avoid unnecessary frustration and wasted effort.

    Providing options such as OAuth login also improves the overall experience by giving users faster and more familiar ways to access the platform. Clear redirects and helpful error messages ensure users always understand what is happening and what to do next.

    Rather than allowing users to complete an entire process only to encounter errors at the end, the system guides them step by step, making the login and registration flow feel simple, predictable, and respectful of the user’s time.


---


### Watch On  YouTube:
[Watch the full video on YouTube](https://youtu.be/Z0YEp1LfFEw?si=fodHQTi4aTn3cObT)


### Implementation Notes
- Framework: Symfony
- Authentication: Custom Symfony Security component `php bin/console make:security:custom`
- Design goal: Simple now, extensible later


### Bundles and Service Providers Used For This Project:
- **Knpuniversity** for Oauth login
- **SeoOptimisation** a custom seo service class to handle optimisation of a web page (Google, Facebook and Twitter Optimisation).


### Screenshots Of Project Interface
![Login](login.png)  ![Registration](signup.png) ![Forgot Password](forgot.png)
