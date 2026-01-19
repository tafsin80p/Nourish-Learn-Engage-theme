const logos = [
  { name: 'WWD', display: 'WWD' },
  { name: 'Business Insider', display: 'BUSINESS INSIDER' },
  { name: 'Self', display: 'Self' },
  { name: 'Forbes', display: 'Forbes' },
  { name: 'TIME', display: 'TIME' },
];

const PressLogos = () => {
  return (
    <section className="py-16 bg-background">
      <div className="container-wellness">
        <p className="text-caption text-center mb-10">As Seen In</p>
        <div className="flex flex-wrap justify-center items-center gap-8 md:gap-16">
          {logos.map((logo) => (
            <div
              key={logo.name}
              className="text-foreground/60 hover:text-foreground transition-colors"
            >
              <span className="text-xl md:text-2xl font-serif font-medium tracking-wide italic">
                {logo.display}
              </span>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
};

export default PressLogos;
