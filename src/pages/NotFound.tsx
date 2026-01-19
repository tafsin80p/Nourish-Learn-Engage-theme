import { useLocation } from "react-router-dom";
import { useEffect } from "react";

const NotFound = () => {
  const location = useLocation();

  useEffect(() => {
    console.error("404 Error: User attempted to access non-existent route:", location.pathname);
  }, [location.pathname]);

  return (
    <div className="flex min-h-screen items-center justify-center bg-background">
      <div className="text-center container-wellness">
        <p className="text-caption mb-4">Error 404</p>
        <h1 className="heading-section mb-4">Page Not Found</h1>
        <p className="text-body mb-8 max-w-md mx-auto">
          The page you're looking for doesn't exist or has been moved. Let's get you back on your wellness journey.
        </p>
        <a href="/" className="btn-primary inline-block">
          Return Home
        </a>
      </div>
    </div>
  );
};

export default NotFound;
