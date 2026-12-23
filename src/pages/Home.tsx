import Hero from '../components/home/Hero';
import ServiceStrip from '../components/home/ServiceStrip';
import Showcase from '../components/home/Showcase';
import BrandStory from '../components/home/BrandStory';
import NewArrivals from '../components/home/NewArrivals';
import PromoBanners from '../components/home/PromoBanners';
import CategoryGrid from '../components/home/CategoryGrid';
import Collections from '../components/home/Collections';
import Campaign from '../components/home/Campaign';
import BestSellers from '../components/home/BestSellers';
import SaleSection from '../components/home/SaleSection';
import ShopTheLook from '../components/home/ShopTheLook';
import Newsletter from '../components/home/Newsletter';
import TrustBar from '../components/home/TrustBar';

export default function Home() {
  return (
    <>
      <Hero />
      <ServiceStrip />
      <Showcase />
      <BrandStory />
      <NewArrivals />
      <PromoBanners />
      <CategoryGrid />
      <Collections />
      <Campaign />
      <BestSellers />
      <SaleSection />
      <ShopTheLook />
      <Newsletter />
      <TrustBar />
    </>
  );
}
