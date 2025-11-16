const path = require("path");

module.exports = {
    mode: "development",
    entry: { admin: path.resolve(__dirname, "spa/admin/Admin.jsx") },
    output: {
        filename: "admin.js",
        path: path.resolve(__dirname, "spa/build"),
    },

    module: {
        rules: [
            {
                test: /\.jsx?$/,
                use: {
                    loader: "babel-loader",
                    options: {
                        presets: ["@babel/preset-react"],
                    },
                },
            },
            {
                test: /\.css?$/,
                use: ["style-loader", "css-loader", "postcss-loader"],
            },
        ],
    },
};
