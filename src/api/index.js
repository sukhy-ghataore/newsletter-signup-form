import axios from "axios";

const namespace = "api";
const version = "v1";

const wpx = axios.create({
    baseURL: `${wpApiSettings.root}${namespace}/${version}`,
    headers: {
        "X-WP-Nonce": wpApiSettings.nonce
    }
});

const newsletterApi = {
    signup(data) {
        return wpx.post("/newsletter-signup", data);
    }
};

export { newsletterApi };
