import { createBrowserRouter } from "react-router";
import HomePage from "./pages/HomePage";
import CategoryPage from "./pages/CategoryPage";
import CalculatorPage from "./pages/CalculatorPage";

export const router = createBrowserRouter([
  {
    path: "/",
    Component: HomePage,
  },
  {
    path: "/category/:slug",
    Component: CategoryPage,
  },
  {
    path: "/calculator/:slug",
    Component: CalculatorPage,
  },
]);