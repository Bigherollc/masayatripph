import _ from "lodash";

export function useHelper() {
    function getRandomString(length = 16) {
        let result = "";
        const characters = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";

        for (let i = 0; i < length; i++) {
            const randomIndex = Math.floor(Math.random() * characters.length);
            
            result += characters.charAt(randomIndex);
        }

        return result;
    }

    function slugify(value) {
        return _.kebabCase(value.replace(/[^\w]+/g, '-'));
    }

    return {
        getRandomString,
        slugify,
    };
}