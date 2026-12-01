import "@fontsource/vazirmatn/400.css";
import "@fontsource/vazirmatn/500.css";
import "@fontsource/vazirmatn/700.css";
import "./theme.scss";
import { startWithInit } from "../../core/bootstrap.js";
import { initContemporaryInteractions } from "./interactions.js";

startWithInit(initContemporaryInteractions);
