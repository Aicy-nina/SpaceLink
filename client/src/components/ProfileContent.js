import { useState } from "react";
import { API_BASE_URL } from "../apiConfig";

function ProfileContent({ user }) {
  const [formData, setFormData] = useState({
    first_name: user.first_name,
    second_name: user.second_name,
    email: user.email,
    phone: user.phone || "",
  });

  const handleChange = (e) => {
    const { name, value } = e.target;
    if (name === "phone") {
      const digits = value.replace(/\D/g, '').slice(0, 10);
      setFormData({ ...formData, [name]: digits });
      return;
    }
    setFormData({ ...formData, [name]: value });
  };

  const handleSubmit = (e) => {
    const token = localStorage.getItem("token");
    e.preventDefault();
    fetch(`${API_BASE_URL}/user_update.php?id=${user.id}`, {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json',
        "Authorization": `Bearer ${token}`
      },
      body: JSON.stringify(formData),
    })
    .then(response => response.json())
    .then(data => {
      alert("Profile updated successfully!");
    })
    .catch(error => {
      console.error('Error updating profile:', error);
      alert("An error occurred while updating the profile.");
    });
  };

  return (
    <div className="container mt-5">
      <h2 className="mb-4 text-center">Edit Profile</h2>
      <div className="row justify-content-center">
        <div className="col-md-8 col-lg-6">
          <div className="card shadow-sm">
            <div className="card-body">
              <form onSubmit={handleSubmit}>
                <div className="mb-3">
                  <label htmlFor="first_name" className="form-label">First Name:</label>
                  <input
                    type="text"
                    id="first_name"
                    name="first_name"
                    className="form-control"
                    value={formData.first_name}
                    onChange={handleChange}
                    required
                  />
                </div>
                <div className="mb-3">
                  <label htmlFor="second_name" className="form-label">Second Name:</label>
                  <input
                    type="text"
                    id="second_name"
                    name="second_name"
                    className="form-control"
                    value={formData.second_name}
                    onChange={handleChange}
                    required
                  />
                </div>
                <div className="mb-3">
                  <label htmlFor="email" className="form-label">Email:</label>
                  <input
                    type="email"
                    id="email"
                    name="email"
                    className="form-control"
                    value={formData.email}
                    onChange={handleChange}
                    required
                  />
                </div>
                <div className="mb-3">
                  <label htmlFor="phone" className="form-label">Phone:</label>
                  <input
                    type="text"
                    id="phone"
                    name="phone"
                    className="form-control"
                    value={formData.phone}
                    onChange={handleChange}
                    minLength={10}
                    maxLength={10}
                    required
                  />
                </div>
                <div className="d-grid">
                  <button type="submit" className="btn btn-primary btn-lg">Save Changes</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}

export default ProfileContent;
