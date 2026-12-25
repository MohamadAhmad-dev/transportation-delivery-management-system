import { Link } from 'react-router'
import '../styles/Navbar.css'

function Navbar(){
    return(
        <header className="navbar">
            <Link to="/dashboard" className="navbar-brand">Transportation & Delivery</Link>

            <div className="navbar-right">
                <span className="navbar-label">Management System</span>
            </div>
        </header>
    )
}

export default Navbar