import { useState, type FormEvent } from 'react';
import { useAuth } from '../context/AuthContext';
import axios from 'axios';
import { useNavigate } from 'react-router';
import '../styles/Auth.css';
import { Link } from 'react-router';

const Register = () => {
    const { register } = useAuth(); // Accessing authentication, This gets the registration function from our AuthContext

    // Managing form values
    const [name, setName] = useState('');
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [passwordConfirmation, setPasswordConfirmation] = useState('');

    const [error, setError] = useState('');
    const [loading, setLoading] = useState(false);

    const navigate = useNavigate(); // gives us a function to navigate between routes.
    // Handling form submission
    const handleSubmit = async (e: FormEvent<HTMLFormElement>) => {
        e.preventDefault();
    // Prevents the browser from refreshing the page when the form is submitted.
        setError('');
        setLoading(true);

        try {
            await register( // Calls our authentication service, which sends the data to Laravel. While the request is running, the button displays Creating Account...
                name,
                email,
                password,
                passwordConfirmation,
            );

            navigate('/dashboard');
        } catch (error) {
            if (axios.isAxiosError(error)) { // Check whether it's an Axios error
                const validationErrors = error.response?.data?.errors; // Get Laravel's validation errors.?:access the next property only if the previous value isn't null or undefined.

                if (validationErrors) { // Check whether validation errors exist
                    setError(Object.values(validationErrors).flat().join(' '));// If they exist, we display them: Gets the values of the object's properties, without their keys, Combines the nested arrays into one array,Combines all the messages into one string, separated by spaces, Stores that message in our React error state
                } else {
                    setError( // If Laravel provides a message, use it, Otherwise, use the fallback message.
                        error.response?.data?.message ||
                        'Registration failed. Please try again.'
                    );
                }
            } else { // If it's not an Axios error
                setError('Something went wrong. Please try again.');
            }
        }
         finally { // Always runs, whether registration succeeds or fails
            setLoading(false);
        }
    };

    return (
        <div className="auth-page">
            <div className="auth-container">
                <h1>Create an Account</h1>

                <form onSubmit={handleSubmit}>
                    <div>
                        <label htmlFor="name">Full Name</label>
                        <input
                            id="name"
                            type="text"
                            value={name}
                            onChange={(e) => setName(e.target.value)}
                            required
                        />
                    </div>

                    <div>
                        <label htmlFor="email">Email</label>
                        <input
                            id="email"
                            type="email"
                            value={email}
                            onChange={(e) => setEmail(e.target.value)}
                            required
                        />
                    </div>

                    <div>
                        <label htmlFor="password">Password</label>
                        <input
                            id="password"
                            type="password"
                            value={password}
                            onChange={(e) => setPassword(e.target.value)}
                            required
                        />
                    </div>

                    <div>
                        <label htmlFor="passwordConfirmation">
                            Confirm Password
                        </label>
                        <input
                            id="passwordConfirmation"
                            type="password"
                            value={passwordConfirmation}
                            onChange={(e) => setPasswordConfirmation(e.target.value)}
                            required
                        />
                    </div>

                    {error && <p className="error-message">{error}</p>}

                    <button type="submit" disabled={loading}>
                        {loading ? 'Creating Account...' : 'Register'}
                    </button>
                </form>

                <p className="auth-link">
                    Already have an account? <Link to="/login">Login</Link>
                </p>
            </div>
        </div>
    );
};

export default Register;
