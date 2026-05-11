# HCI Written Answers

## HCI Principles Applied

1. Visibility of System Status  
   The interface shows feedback messages after login, OTP sending, OTP validation, logout, and mailbox sending. This helps users understand what the system has done and what step comes next.

2. Consistency and Standards  
   Buttons, input fields, navigation links, cards, and page headings use the same visual style across login, OTP, dashboard, mailbox, and chatbot screens. This makes the system easier to learn because users do not need to relearn each page.

3. Error Prevention and Handling  
   Required fields, email validation, numeric OTP input, and clear error messages prevent incomplete or incorrect submissions. When a wrong OTP is entered, the user receives a direct message and can try again without losing the whole flow.

4. User Control and Freedom  
   Users can switch between email and phone OTP, go back from OTP screens, log out, change mailbox folders, close the compose modal, and return to the dashboard. These choices give users control over navigation.

## Improved User Flow

1. User opens App Hub login screen.
2. User enters name and email or chooses simulated Google login.
3. If using regular login, user chooses email or phone OTP.
4. System generates and displays a demo OTP for classroom testing.
5. User enters the 6-digit OTP.
6. System validates the OTP and opens the protected dashboard.
7. User reviews verification status and chooses Mailbox or AI Chatbot.
8. In Mailbox, user can search messages, open previews, compose email, and view Sent Mail.
9. In AI Chatbot, user can send questions or use quick prompts.
10. User logs out when finished.

## UI/UX Improvements

- Clear dashboard layout with visible module cards.
- Consistent colors, spacing, typography, and button styles.
- Minimal screens with only the controls needed for each task.
- Responsive layout for mobile and desktop screens.
- Immediate feedback for successful actions and validation errors.
