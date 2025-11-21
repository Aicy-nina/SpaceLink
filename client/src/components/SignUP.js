import React, { useState } from "react";
import { useNavigate } from "react-router-dom";
import "../styling/signin.css";
import LoginNav from "./LoginNav";
import { API_BASE_URL } from "../apiConfig";

function SignUpPage() {
    const [formData, setFormData] = useState({
        role: "",
        firstName: "",
        secondName: "",
        email: "",
        phone: "",
        password: "",
        nationalId: "",
    });
    const [adminMessage, setAdminMessage] = useState("");
    const navigate = useNavigate();

    const handleChange = (e) => {
        const { name, value, files } = e.target;
        let nextValue = files ? files[0] : value;

        if (name === "phone") {
            nextValue = value.replace(/\D/g, '').slice(0, 10);
        }

        setFormData(prevState => ({
            ...prevState,
            [name]: nextValue 
        }));
    };

    const handleSubmit = (e) => {
        e.preventDefault();

        if (formData.phone.length !== 10) {
            alert("Phone number must be exactly 10 digits.");
            return;
        }

        if (formData.role === "Space_Owner" && !formData.nationalId.trim()) {
            alert("National ID is required for space owners.");
            return;
        }

        const apiEndpoint = formData.role === "Space_Owner"
            ? `${API_BASE_URL}/admin_signup.php`
            : `${API_BASE_URL}/signup.php`;

        const formDataToSend = new FormData();
        formDataToSend.append("first_name", formData.firstName);
        formDataToSend.append("second_name", formData.secondName);
        formDataToSend.append("email", formData.email);
        formDataToSend.append("phone", formData.phone);
        formDataToSend.append("password", formData.password);

        if (formData.role === "Space_Owner") {
            formDataToSend.append("national_id", formData.nationalId);
        }

        fetch(apiEndpoint, {
            method: 'POST',
            body: formDataToSend
        })
        .then(async res => {
            // Check if response is JSON
            const contentType = res.headers.get("content-type");
            if (contentType && contentType.includes("application/json")) {
                const data = await res.json();
                if (!res.ok) {
                    // Extract error message from response
                    const errorMessage = data.error || data.message || `HTTP error! status: ${res.status}`;
                    throw new Error(errorMessage);
                }
                return data;
            } else {
                // If not JSON, read as text
                const text = await res.text();
                if (!res.ok) {
                    throw new Error(`Server error (${res.status}): ${text.substring(0, 100)}`);
                }
                throw new Error("Unexpected response format from server");
            }
        })
        .then(data => {
            if (formData.role === "Space_Owner") {
                setAdminMessage("Your account will be created after the document has been verified.");
            } else {
                navigate('/login');
                alert("Account Created Successfully!");
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert(error.message || "An unexpected error occurred");
        });
    };

    return (
        <div>
        <LoginNav />
        <div className="signup-container">
            <div className="signup-card">
                <h2 className='text-color'>Sign Up</h2>
                <form onSubmit={handleSubmit}>
                    <div className="form-group">
                        <label className='text-color' htmlFor="role">Role:</label>
                        <select
                            id="role"
                            name="role"
                            value={formData.role}
                            onChange={handleChange}
                            required
                        >
                            <option value="">Select a role</option>
                            <option value="user">User</option>
                            <option value="Space_Owner">Space_Owner</option>
                        </select>
                    </div>

                    {formData.role && (
                        <>
                            <div className="form-group">
                                <label className='text-color' htmlFor="firstName">First Name:</label>
                                <input
                                    type="text"
                                    id="firstName"
                                    name="firstName"
                                    placeholder="Enter your first name"
                                    value={formData.firstName}
                                    onChange={handleChange}
                                    required
                                />
                            </div>
                            <div className="form-group">
                                <label className='text-color' htmlFor="secondName">Second Name:</label>
                                <input
                                    type="text"
                                    id="secondName"
                                    name="secondName"
                                    placeholder="Enter your second name"
                                    value={formData.secondName}
                                    onChange={handleChange}
                                    required
                                />
                            </div>
                            <div className="form-group">
                                <label className='text-color' htmlFor="email">Email:</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    placeholder="Enter your email"
                                    value={formData.email}
                                    onChange={handleChange}
                                    required
                                />
                            </div>
                            <div className="form-group">
                                <label className='text-color' htmlFor="phone">Phone Number:</label>
                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    placeholder="Enter your phone number"
                                    value={formData.phone}
                                    onChange={handleChange}
                                    minLength={10}
                                    maxLength={10}
                                    required
                                />
                            </div>
                            <div className="form-group">
                                <label className='text-color' htmlFor="password">Password:</label>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Enter your password"
                                    value={formData.password}
                                    onChange={handleChange}
                                    required
                                />
                            </div>
                            {formData.role === "Space_Owner" && (
                                <div className="form-group">
                                    <label className='text-color' htmlFor="nationalId">National ID:</label>
                                    <input
                                        type="text"
                                        id="nationalId"
                                        name="nationalId"
                                        placeholder="Enter your national ID"
                                        value={formData.nationalId}
                                        onChange={handleChange}
                                        required
                                    />
                                </div>
                            )}
                        </>
                    )}
                    <button type="submit" className="button-submit">Sign Up</button>
                </form>
                {adminMessage && <p className="admin-message text-warning fw-bold">{adminMessage}</p>}
                <div className="login-link">
                    <span className='text-color'>Already have an account? </span><a href="/login">Log In</a>
                </div>
            </div>
          
        </div>
        </div>
    );
}

export default SignUpPage;
