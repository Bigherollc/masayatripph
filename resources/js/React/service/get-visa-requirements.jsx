import { API_GET_VISA_REQUIREMENTS } from "../config/api";
import fetcher from "../utils/fetcher";
import { ZYLALABS_TOKEN } from "../config/app";

export default async function getVisaRequirements(passport, destination) {
    const res = await fetcher(
        API_GET_VISA_REQUIREMENTS,
        { passport: passport, destination: destination },
        "GET",
        ZYLALABS_TOKEN
    );
    return res;
}
