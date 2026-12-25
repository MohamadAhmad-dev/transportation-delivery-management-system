import { NavLink } from 'react-router'
import '../styles/Sidebar.css'

function Sidebar(){
    return(
        <aside className="sidebar">
            <nav className="sidebar-nav">
                <NavLink to="/dashboard" end className={({ isActive }) => isActive ? 'sidebar-link active' : 'sidebar-link'}>Dashboard</NavLink>

                <NavLink to="/drivers" className={({ isActive }) => isActive ? 'sidebar-link active' : 'sidebar-link'}>Drivers</NavLink>

                <NavLink to="/vehicles" className={({ isActive }) => isActive ? 'sidebar-link active' : 'sidebar-link'}>Vehicles</NavLink>

                <NavLink to="/deliveries" className={({ isActive }) => isActive ? 'sidebar-link active' : 'sidebar-link'}>Deliveries</NavLink>
            </nav>
        </aside>
    )
}

export default Sidebar

/* 
    NavLink pays attention to the browser's URL bar to see where I am currently.

    end: If I visit /dashboard/settings, the button turns off because the URL kept going.
    Without end: The button would stay lit up for every sub-page inside the dashboard.


    className={({ isActive }) => ...} (The Style Switcher)
    This part automatically changes how the button looks by swapping its CSS classes:
    1. React checks if I am currently on /dashboard. It stores the answer (true or false) inside isActive.
    2. The ? and : act like a quick If / Else check:
	    • If isActive is true: Give the button two classes: 'sidebar-link active' (normal style + highlighted style).
	    • Else (isActive is false): Give the button just one class: 'sidebar-link' (normal style only).

*/