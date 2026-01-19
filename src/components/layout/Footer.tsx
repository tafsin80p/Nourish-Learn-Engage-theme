import { Instagram, Twitter, Youtube, Facebook } from 'lucide-react';
import { Link } from 'react-router-dom';
import { Apple } from 'lucide-react';

const Footer = () => {
  const footerLinks = {
    Shop: ['Yoga', 'Fitness', 'Wellness', 'Instructors'],
    About: ['Our Story', 'Careers', 'ALO Cares'],
    Support: ['FAQs', 'Contact Us', 'Accessibility'],
    Legal: ['Privacy Policy', 'Terms of Use'],
  };

  const socialLinks = [
    { icon: Instagram, href: '#', label: 'Instagram' },
    { icon: Twitter, href: '#', label: 'Twitter' },
    { icon: Youtube, href: '#', label: 'YouTube' },
    { icon: Facebook, href: '#', label: 'Facebook' },
  ];

  return (
    <footer className="bg-foreground text-background">
      <div className="container-wellness py-16">
        {/* Main Footer */}
        <div className="grid grid-cols-2 md:grid-cols-6 gap-8 pb-12 border-b border-background/10">
          {/* Brand */}
          <div className="col-span-2">
            <Link to="/" className="inline-block mb-4">
              <span className="font-serif text-2xl font-medium text-background uppercase">
                Floara
              </span>
            </Link>
            <p className="text-sm text-background/60 mb-4 max-w-xs">
              Part of the FLOARA family?
              <br />
              <Link to="/download" className="underline hover:text-background">
                Get wellness on the go.
              </Link>
            </p>
            {/* App Store Button */}
            <button className="flex items-center gap-2 bg-background/10 hover:bg-background/20 transition-colors rounded-lg px-4 py-2 text-sm">
              <Apple className="w-5 h-5" />
              <span>App Store</span>
            </button>
          </div>

          {/* Links */}
          {Object.entries(footerLinks).map(([title, links]) => (
            <div key={title}>
              <h3 className="font-medium text-background mb-4 text-sm uppercase tracking-wide">{title}</h3>
              <ul className="space-y-3">
                {links.map((link) => (
                  <li key={link}>
                    <a
                      href="#"
                      className="text-sm text-background/60 hover:text-background transition-colors"
                    >
                      {link}
                    </a>
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </div>

        {/* Bottom Footer */}
        <div className="pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
          <p className="text-sm text-background/60">
            © {new Date().getFullYear()} FLOARA. Wellness On The Go.
          </p>
          <div className="flex items-center gap-6 text-sm text-background/60">
            <a href="#" className="hover:text-background transition-colors">Privacy</a>
            <a href="#" className="hover:text-background transition-colors">Cookies</a>
            <a href="#" className="hover:text-background transition-colors">Accessibility Statement</a>
          </div>
        </div>
      </div>
    </footer>
  );
};

export default Footer;
