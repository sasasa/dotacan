import { defineConfig, devices } from "@playwright/test";

export default defineConfig({
    testDir: "./tests/e2e",
    fullyParallel: false,
    retries: 0,
    workers: 1,
    reporter: "list",
    use: {
        baseURL: "http://localhost",
        headless: true,
        screenshot: "only-on-failure",
        video: "off",
    },
    projects: [
        {
            name: "chromium",
            use: {
                ...devices["Desktop Chrome"],
                launchOptions: {
                    executablePath:
                        process.env.PLAYWRIGHT_BROWSERS_PATH &&
                        process.env.PLAYWRIGHT_BROWSERS_PATH !== "0"
                            ? `${process.env.PLAYWRIGHT_BROWSERS_PATH}/chromium-1217/chrome-linux64/chrome`
                            : ".playwright/chromium-1217/chrome-linux64/chrome",
                },
            },
        },
    ],
});
