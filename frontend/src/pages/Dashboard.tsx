import '../styles/Dashboard.css';

function Dashboard() {
    return (
        <section className="dashboard">

            <div className="dashboard-header">
                <h1>Dashboard</h1>
                <p>Welcome to your transportation management dashboard.</p>
            </div>

            <div className="dashboard-cards">

                <div className="dashboard-card">
                    <h3>Total Drivers</h3>
                    <p>0</p>
                </div>

                <div className="dashboard-card">
                    <h3>Total Vehicles</h3>
                    <p>0</p>
                </div>

                <div className="dashboard-card">
                    <h3>Total Deliveries</h3>
                    <p>0</p>
                </div>

                <div className="dashboard-card">
                    <h3>Pending Deliveries</h3>
                    <p>0</p>
                </div>

            </div>

        </section>
    );
}

export default Dashboard;