/** @type {import('eslint').Linter.Config} */
module.exports = {
  root: true,
  parser: "@typescript-eslint/parser",
  parserOptions: {
    ecmaVersion: 2022,
    sourceType: "module"
  },
  plugins: ["@typescript-eslint"],
  extends: ["eslint:recommended"],
  env: {
    browser: true,
    es2022: true,
    node: true
  },
  rules: {
    "no-console": ["warn", { allow: ["warn", "error"] }],
    "no-debugger": "error",
    eqeqeq: ["error", "always"],
    "prefer-const": "error",
    "no-var": "error"
  },
  overrides: [
    {
      files: ["**/*.ts"],
      extends: ["plugin:@typescript-eslint/recommended"],
      rules: {
        "@typescript-eslint/no-unused-vars": ["error", { argsIgnorePattern: "^_" }],
        "@typescript-eslint/no-explicit-any": "warn"
      }
    },
    {
      files: ["scripts/**/*.mjs", "tests/**/*.ts"],
      rules: {
        "no-console": "off"
      }
    }
  ],
  ignorePatterns: ["node_modules", "public", "prototypes", "dist"]
};
