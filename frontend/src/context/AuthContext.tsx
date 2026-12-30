
import {
    createContext,
    useContext,
    useEffect,
    useState,
    type ReactNode,
} from 'react';

import {
    getCurrentUser,
    login as loginUser,
    logout as logoutUser,
    register as registerUser,
    type User,
} from '../services/authService';

// Define the authentication context structure
interface AuthContextType {
    user: User | null;
    loading: boolean;
    register: (
        name: string,
        email: string,
        password: string,
        password_confirmation: string,
    ) => Promise<User>;
    login: (email: string, password: string) => Promise<User>;
    logout: () => Promise<void>;
}

// Create the authentication context
const AuthContext = createContext<AuthContextType | undefined>(undefined);

// Provide authentication state and functions to the application
export const AuthProvider = ({ children }: { children: ReactNode }) => {
    const [user, setUser] = useState<User | null>(null);
    // user: Stores the currently authenticated user.
    // null: Means no authenticated user is currently available.

    const [loading, setLoading] = useState(true);
    // loading: Indicates whether we're still checking the authentication status.

    // Check whether a user is already authenticated when the application starts
    // Imagine a customer logs in and then refreshes the browser.
    // React's memory resets when the page reloads. Without this check, React would initially think the customer is logged out.
    useEffect(() => {
        const checkAuthentication = async () => {
            try {
                const currentUser = await getCurrentUser();
                setUser(currentUser);
            } catch {
                setUser(null);
            } finally {
                setLoading(false);
            }
        };

        void checkAuthentication();
    }, []);

    // Register a new user
    const handleRegister = async (
        name: string,
        email: string,
        password: string,
        password_confirmation: string,
    ): Promise<User> => {
        const registeredUser = await registerUser(
            name,
            email,
            password,
            password_confirmation,
        );

        setUser(registeredUser);

        return registeredUser;
    };

    // Log in an existing user
    const handleLogin = async (
        email: string,
        password: string,
    ): Promise<User> => {
        const loggedInUser = await loginUser(email, password);

        setUser(loggedInUser);

        return loggedInUser;
    };

    // Log out the current user
    const handleLogout = async (): Promise<void> => {
        await logoutUser();
        setUser(null);
    };

    return (
        <AuthContext.Provider
            value={{
                user,
                loading,
                register: handleRegister,
                login: handleLogin,
                logout: handleLogout,
            }}
        >
            {children}
        </AuthContext.Provider>
    );
};

// Custom hook for accessing authentication context
export const useAuth = (): AuthContextType => {
    const context = useContext(AuthContext);

    if (context === undefined) {
        throw new Error('useAuth must be used within an AuthProvider');
    }

    return context;
};
