import axios from 'axios';

const api = axios.create({ // reusable Axios instance.
    // Laravel backend URL
    baseURL: 'http://localhost:8000',

    // Allow the browser to send and receive cookies
    withCredentials: true,

    // Allow Axios to send Laravel's CSRF token
    withXSRFToken: true,

    // Tell Laravel that we expect JSON responses
    headers: {
        Accept: 'application/json',
    },
});

export const initializeCsrf = async (): Promise<void> => {
    await api.get('/sanctum/csrf-cookie');
};

export default api; // Makes this instance available in other files.

// When a user logs in, Laravel creates a session and the browser stores the session cookie. Axios must be configured to send that cookie with subsequent requests.

// initializeCsrf: Initialize Laravel Sanctum's CSRF protection.
// Before React sends a login or registration request, it must initialize CSRF protection.
// This function Contacts Laravel's built-in endpoint: GET http://localhost:8000/sanctum/csrf-cookie
// Laravel then Generates a CSRF token, Sends the necessary cookies to the browser, Allows Axios to use the CSRF cookie when sending subsequent requests.
// CSRF protection helps prevent malicious websites from making unauthorized requests using a user's authenticated session

// in other words, Laravel creates a unique, secret security code (a CSRF token) to prove that future requests actually come from your app and not a malicious fake website.
// Laravel attaches this secret code inside an XSRF-TOKEN cookie (alongside your session cookie) and sends it back to the user's browser, which automatically saves it.
// When your React app makes its next request (like submitting the login form with Axios), Axios automatically reads that XSRF-TOKEN cookie from the browser and attaches it to the request's X-XSRF-TOKEN header.
// Laravel checks that the header matches the cookie, confirming the request is safe to process.

// Promise: a placeholder for a result that isn't ready yet—like a restaurant buzzer that goes off when your food is done,
// letting you do other things while you wait instead of standing frozen at the counter.