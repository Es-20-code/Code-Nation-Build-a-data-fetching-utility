interface AsteroidApiResponse {
    id?: string;
    name?: string;
    nasa_jpl_url?: string;
    is_potentially_hazardous_asteroid?: boolean;
    [key: string]: unknown;
}

async function getAsteroids() {
    const fallbackApiKey = "DEMO_KEY";
    const rawApiKey = process.env.NASA_API_KEY || process.env.API_KEY || "";
    const placeholderValues = new Set(["", "fj10BqtNYmd2w0jbiZ80IXhU40sXX3LteKjLvtQR", "DEMO_KEY"]);
    const initialApiKey = rawApiKey && !placeholderValues.has(rawApiKey.trim())
        ? rawApiKey.trim()
        : fallbackApiKey;

    const tryRequest = async (apiKey: string) => {
        const url = new URL("https://api.nasa.gov/neo/rest/v1/neo/3542519");
        url.searchParams.set("api_key", apiKey);

        const response = await fetch(url.toString());
        const bodyText = await response.text();

        if (!response.ok) {
            return { ok: false as const, status: response.status, bodyText };
        }

        try {
            const data = JSON.parse(bodyText) as AsteroidApiResponse;
            return { ok: true as const, data };
        } catch {
            return { ok: false as const, status: 500, bodyText: "The JSON is not valid" };
        }
    };

    try {
        const firstAttempt = await tryRequest(initialApiKey);

        if (firstAttempt.ok) {
            return firstAttempt.data;
        }

        const isInvalidKey = firstAttempt.status === 403 && firstAttempt.bodyText.includes("API_KEY_INVALID");

        if (isInvalidKey && initialApiKey !== fallbackApiKey) {
            console.warn("The configured API key is invalid. Retrying with DEMO_KEY...");
            const secondAttempt = await tryRequest(fallbackApiKey);

            if (secondAttempt.ok) {
                return secondAttempt.data;
            }

            console.error(`Error: the API responded with status ${secondAttempt.status}`);
            console.error(secondAttempt.bodyText);
            return null;
        }

        console.error(`Error: the API responded with status ${firstAttempt.status}`);
        console.error(firstAttempt.bodyText);
        return null;
    } catch (error) {
        console.error("Error connecting to the API:", error);
        return null;
    }
}

async function main() {
    const asteroids = await getAsteroids();
    console.log(JSON.stringify(asteroids, null, 2));
}

main();