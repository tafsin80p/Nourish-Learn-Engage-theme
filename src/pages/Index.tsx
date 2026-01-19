import Navbar from '@/components/layout/Navbar';
import Hero from '@/components/sections/Hero';
import WellnessRoutine from '@/components/sections/WellnessRoutine';
import MovementCategories from '@/components/sections/MovementCategories';
import MeetExperts from '@/components/sections/MeetExperts';
import Benefits from '@/components/sections/Benefits';
import ReviewsSection from '@/components/sections/ReviewsSection';
import PressLogos from '@/components/sections/PressLogos';
import WellnessJourneyCTA from '@/components/sections/WellnessJourneyCTA';
import FAQ from '@/components/sections/FAQ';
import Footer from '@/components/layout/Footer';

const Index = () => {
  return (
    <div className="min-h-screen bg-background">
      <Navbar />
      <main>
        <Hero 
          useVideo={true} 
          videoSrc="https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4" 
        />
        <WellnessRoutine />
        <MovementCategories />
        <MeetExperts />
        <Benefits />
        <ReviewsSection />
        <PressLogos />
        <WellnessJourneyCTA />
        <FAQ />
      </main>
      <Footer />
    </div>
  );
};

export default Index;
