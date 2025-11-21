import React, { useState, useEffect } from 'react';
import ProfileNav from "./ProfileNav";
import ProfileContent from "./ProfileContent";
import BookingsContent from "./BookingsContent";
import SpacesContent from "./SpaceContent";
import Footer from './Footer';
import Admin from './Admin';

function Profile() {
  const [isMenuOpen, setIsMenuOpen] = useState(false);
  const [activeSection, setActiveSection] = useState('Profile');
  const [user, setUser] = useState(null);
  const [error, setError] = useState(null);

  useEffect(() => {
    const storedUser = localStorage.getItem("user");
    if (!storedUser) {
      setError("No user is logged in");
      return;
    }
    try {
      const parsed = JSON.parse(storedUser);
      // Normalize fields expected elsewhere in the app
      const normalizedUser = {
        id: parsed.id,
        first_name: parsed.first_name,
        second_name: parsed.second_name,
        email: parsed.email,
        phone: parsed.phone,
        role: parsed.is_admin,   // boolean
        owner: parsed.is_owner,  // boolean
        is_owner: parsed.is_owner,
      };
      setUser(normalizedUser);
    } catch {
      setError("Invalid user data");
    }
  }, []);

  if (error) {
    return <div>Error: {error}</div>;
  }

  if (!user) {
    return <div>Loading...</div>;
  }

  const toggleMenu = () => {
    setIsMenuOpen(!isMenuOpen);
  };

  const renderContent = () => {
    switch (activeSection) {
      case 'Profile':
        return <ProfileContent user={user} />;
      case 'Bookings':
        return user.role ? <div>Access Denied</div> : <BookingsContent user={user} />;
      case 'Spaces':
        return (user.role || user.owner) ? <SpacesContent user={user} /> : <div>Access Denied</div>;
      case 'Admin':
        return user.owner ? <Admin user={user} /> : <div>Access Denied</div>;
      default:
        return <ProfileContent user={user} />;
    }
  };

  return (
    <div>
      <ProfileNav />
      <div className="sidebar sidebar-bg p-3" id="sidebar" style={{ width: isMenuOpen ? '250px' : '80px' }}>
        <button className="btn btn-bg mb-3" id="menuButton" onClick={toggleMenu}>
          ☰
        </button>
        <div className={`canvas-menu ${isMenuOpen ? 'open' : ''}`}>
          <ul style={{ listStyleType: 'none', padding: 0, margin: 0 }}>
            <li style={{ marginBottom: '10px' }}>
              <button
                className={`btn ${activeSection === 'Profile' ? 'btn-primary' : 'btn-outline-primary'}`}
                onClick={() => setActiveSection('Profile')}
              >
                Profile
              </button>
            </li>
            {!user.role && (
              <li style={{ marginBottom: '10px' }}>
                <button
                  className={`btn ${activeSection === 'Bookings' ? 'btn-primary' : 'btn-outline-primary'}`}
                  onClick={() => setActiveSection('Bookings')}
                >
                  Bookings
                </button>
              </li>
            )}
            {(user.role || user.owner) && (
              <li style={{ marginBottom: '10px' }}>
                <button
                  className={`btn ${activeSection === 'Spaces' ? 'btn-primary' : 'btn-outline-primary'}`}
                  onClick={() => setActiveSection('Spaces')}
                >
                  Spaces
                </button>
              </li>
            )}
            {user.owner && (
              <li style={{ marginBottom: '10px' }}>
                <button
                  className={`btn ${activeSection === 'Admin' ? 'btn-primary' : 'btn-outline-primary'}`}
                  onClick={() => setActiveSection('Admin')}
                >
                  Admin
                </button>
              </li>
            )}
          </ul>
        </div>
      </div>

      <div
        className="container mt-5"
        style={{ flex: 1, marginLeft: isMenuOpen ? '250px' : '80px' }}
      >
        {renderContent()}
      </div>
      <div className="page-container">
        <div className="content-wrap">
        </div>
        <Footer />
      </div>
    </div>
  );
}

export default Profile;
