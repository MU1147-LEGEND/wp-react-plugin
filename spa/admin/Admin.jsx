import ReactDOM from "react-dom/client";
import React from "react";
import "./styles.css";
import CreatePost from "./CreatePost.jsx";

const Admin = () => {
    return (
        <>
            <div className="max-w-[90rem] mx-auto">
                <h1 className="!text-3xl text-center">Admin Quick Notes</h1>

                <CreatePost />
            </div>
        </>
    );
};
export default Admin;

ReactDOM.createRoot(document.getElementById("wp-react-plugin-id")).render(
    <Admin />
);
