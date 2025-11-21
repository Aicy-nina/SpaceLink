import { useState, useEffect } from "react";
import { useNavigate, Link } from "react-router-dom";
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faUserCircle } from '@fortawesome/free-solid-svg-icons';
import { useAuth0 } from "@auth0/auth0-react";

function Navbar() {
  const [isLoggedIn, setIsLoggedIn] = useState(false); // For local authentication
  const [firstName, setFirstName] = useState("");
  const navigate = useNavigate();
  const { logout: auth0Logout, isAuthenticated, user: auth0User } = useAuth0(); // Auth0 hook

  useEffect(() => {
    const storedUser = localStorage.getItem("user");

    if (storedUser) {
      try {
        const user = JSON.parse(storedUser);
        setIsLoggedIn(true);
        setFirstName(user.first_name || user.firstName || "User");
      } catch {
        setIsLoggedIn(false);
        setFirstName("");
      }
    } else if (isAuthenticated) {
      setIsLoggedIn(true);
      setFirstName(auth0User?.given_name || "User"); // Use Auth0 user details if available
    } else {
      setIsLoggedIn(false);
      setFirstName("");
    }
  }, [isAuthenticated, auth0User]);

  const handleLogin = () => {
    if (isLoggedIn) {
      logout();
    } else {
      navigate("/login");
    }
  };

  const logout = () => {
    // If using Auth0, logout from Auth0
    if (isAuthenticated) {
      auth0Logout({ returnTo: window.location.origin }); // Redirect to home page or login page
    }

    // Clear local authentication for PHP backend
    setIsLoggedIn(false);
    setFirstName("");
    localStorage.removeItem("token");
    localStorage.removeItem("user");
    navigate("/login");
  };

  return (
    <nav className="navbar navbar-expand-lg fixed-top navbar-scroll custom-navbar">
      <div className="container-fluid d-flex justify-content-between align-items-center">
        <Link to={"/"} className="link-color"><h2 className="brand m-0 main-text">SPACELINK</h2></Link>
        <div className="collapse navbar-collapse justify-content-center" id="navbarExample01">
          <ul className="navbar-nav mb-2 mb-lg-0">
            <li className="nav-item active">
              <Link to={"/"} className="link-color">
                <span className="nav-link main-text" aria-current="page">Home</span>
              </Link>
            </li>
            
            <li className="nav-item">
            <Link to={"/aboutus"} className="link-color">
              <span className="nav-link main-text" aria-current="page" href="#about">About Us</span>
              </Link>
            </li>
            <li className="nav-item">
            <Link to={"/services"} className="link-color">
                <span className="nav-link main-text" aria-current="page">Services</span>  
              </Link>
            </li>
            <li className="nav-item">
              <Link to={"/contact"} className="link-color">
                <span className="nav-link main-text" aria-current="page">Contact</span>
              </Link>
            </li>
          </ul>
        </div>
        {isLoggedIn && (
          <Link to={"/profile"}>
            <span className="navbar-text me-3 main-text link-color profile-btn">
              <FontAwesomeIcon icon={faUserCircle} size="lg" className="me-2 main-text" id="svg"/>
              <span>{firstName}</span>
            </span>
          </Link>
        )}
        <button className="btn btn-outline-light navbtn me-0" onClick={handleLogin}>
          <span>{isLoggedIn ? "Logout" : "Login"}</span>
        </button>
      </div>
    </nav>
  );
}

export default Navbar;
