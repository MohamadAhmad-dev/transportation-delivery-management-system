import { Link, useNavigate } from 'react-router'
import '../styles/Navbar.css'
import { useAuth } from '../context/AuthContext';

function Navbar(){
    const { user, logout } = useAuth(); // currently logged-in user's information & logout function from AuthContext.
    const navigate = useNavigate();

    // Handle user logout
    const handleLogout = async () => {
        try {
            await logout();
            navigate('/login');
        } catch {
            alert('Logout failed. Please try again.');
        }
    };

    return(
        <header className="navbar">
            <Link to="/dashboard" className="navbar-brand">Transportation & Delivery Management System</Link>

            <div className="navbar-right">
                <div className="navbar-user">
                    <span className="navbar-name">{user?.name}</span> {/* safely checks if user exists before reading .name */}
                    <span className="navbar-role">{user?.role}</span>
                </div>
                <button onClick={handleLogout}>
                    Logout
                </button>
            </div>
        </header>
    )
}

export default Navbar