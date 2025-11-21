import { useState, useEffect } from "react";
import { useNavigate, Link } from "react-router-dom";

function Navbar() {
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [firstName, setFirstName] = useState("");
  const navigate = useNavigate();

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
    }
  }, []);

  function handleLogin() {
    if (isLoggedIn) {
      logout();
    } else {
      navigate("/login");
    }
  }

  function logout() {
    setIsLoggedIn(false);
    setFirstName("");
    localStorage.removeItem("token");
    localStorage.removeItem("user");
    navigate("/login");
  }

  return (
    <nav className="navbar navbar-expand-lg fixed-top navbar-scroll custom-navbar">
      <div className="container-fluid d-flex justify-content-between align-items-center">
        <Link to={"/"} className="link-color"><h2 className="brand m-0 main-text">SPACELINK</h2></Link>
   
        <button className="btn main-button navbtn me-0" onClick={handleLogin}>
          <span>{isLoggedIn ? "Logout" : "Login"}</span>
        </button>
      </div>
    </nav>
  );
}

export default Navbar;
