import "@fontsource/vazirmatn/400.css";
import "@fontsource/vazirmatn/500.css";
import "@fontsource/vazirmatn/700.css";
import "@fontsource/noto-naskh-arabic/400.css";
import "@fontsource/noto-naskh-arabic/600.css";
import "@fontsource/noto-naskh-arabic/700.css";
import "./theme.scss";
import { startWithInit } from "../../core/bootstrap.js";
import { initDarkLuxuryInteractions } from "./interactions.js";

startWithInit(initDarkLuxuryInteractions);
