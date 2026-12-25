import { Link } from 'react-router'

function Home(){
    return(
        <main>
            <h1>Transportation & Delivery Management System</h1>
            <p>Welcome to the transportation and delivery management system.</p>

            <Link to="/dashboard">Go to Dashboard</Link>
        </main>
    )
}

export default Home