export const postNote = async (note, description) => {
    const response = await fetch(`${wrpApi.root}wp/v2/quick_note`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-WP-Nonce": wrpApi.nonce, // secure token
        },
        body: JSON.stringify({
            title: note,
            content: description,
            status: "publish",
        }),
    })
        .then((res) => res.json())
        .then((data) => data)
        .catch((err) => console.log(err));

    if (response.id) {
        return true;
    } else {
        return false;
    }
};
