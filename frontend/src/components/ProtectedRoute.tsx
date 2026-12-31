import { Navigate, Outlet } from 'react-router';
import { useAuth } from '../context/AuthContext';

const ProtectedRoute = () => {
    const { user, loading } = useAuth();// Gets two values from our AuthContext:user: The currently authenticated user, or null if nobody is logged in.
                                        // loading: Whether React is still checking the authentication session.

    // Wait until authentication check is completed
    if (loading) {
        return <p>Loading...</p>;
    }

    // Redirect guests to the login page
    if (!user) {
        return <Navigate to="/login" replace />;
    }

    // Display the requested protected page
    return <Outlet />;
};

export default ProtectedRoute;