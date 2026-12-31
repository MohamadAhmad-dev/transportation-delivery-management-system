import './App.css'
import { Routes, Route } from 'react-router'
import Home from './pages/Home'
import Dashboard from './pages/Dashboard'
import Drivers from './pages/Drivers'
import Vehicles from './pages/Vehicles'
import Deliveries from './pages/Deliveries'
import NotFound from './pages/NotFound'
import Register from './pages/Register'
import AppLayout from './layouts/AppLayout'
import ProtectedRoute from './components/ProtectedRoute';
import Login from './pages/Login';

function App() {

  return (
    <>
    <Routes>
      {/* public route: */}
      <Route path='/' element={<Home />} />
      <Route path='/register' element={<Register />} />
      <Route path='/login' element={<Login />} />
      
      {/* routes sharing the same layout: */}
      {/* ProtectedRoute: Checks whether the user is authenticated. */}
      <Route element={<ProtectedRoute />}>
        <Route element={<AppLayout />}>
          <Route path="/dashboard" element={<Dashboard />} />
          <Route path="/drivers" element={<Drivers />} />
          <Route path="/vehicles" element={<Vehicles />} />
          <Route path="/deliveries" element={<Deliveries />} />
        </Route>
      </Route>

      {/* notFound page route: */}
      <Route path='*' element={<NotFound />} />
    </Routes>
    </>
  )
}

export default App
