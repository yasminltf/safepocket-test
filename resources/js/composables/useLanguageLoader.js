export async function useLanguageLoader(languages)
{
    const modules = {};

    // 1. Use Object.keys() to get an array of the language codes ['en', 'it', 'de']
    const langCodes = Object.keys(languages);

    // 2. Create an array of import promises
    const importPromises = langCodes.map(langCode => {
        return import(`../lang/${langCode}.js`);
    });

    // 3. Wait for all imports to resolve at once
    const resolvedModules = await Promise.all(importPromises);

    // 4. Populate your modules object correctly
    langCodes.forEach((langCode, index) => {
        // The module's content is usually in the .default property
        modules[langCode] = resolvedModules[index].default;
    });

    return modules
}
