import React, { useState } from "react";
import { postNote } from "./postNote.js";
const CreatePost = () => {
    const [note, setNote] = useState("");
    const [description, setDescription] = useState("");

    return (
        <>
            <label
                htmlFor="title"
                className="block mb-2 text-left font-medium text-gray-900 dark:text-gray-300"
            >
                Note Title
            </label>
            <input
                type="text"
                className="border !p-1.5 rounded w-1/2"
                placeholder="Create a note"
                id="title"
                value={note}
                onChange={(e) => {
                    setNote(e.target.value);
                }}
            />

            <label
                htmlFor="description"
                className="block mt-5 mb-2 text-left font-medium text-gray-900 dark:text-gray-300"
            >
                Note Description
            </label>
            <textarea
                name="description"
                id="description"
                placeholder="Note Description"
                cols="50"
                rows="5"
                className="p-2 w-1/2"
                value={description}
                onChange={(e) => setDescription(e.target.value)}
            ></textarea>
            <button
                onClick={() => {
                    const res = postNote(note, description);
                    if (res) {
                        alert("Note created successfully");
                        setNote("");
                        setDescription("");
                    }
                }}
                className="block w-1/2 bg-blue-500 text-white !p-2 rounded "
            >
                Create Note
            </button>
        </>
    );
};
export default CreatePost;
