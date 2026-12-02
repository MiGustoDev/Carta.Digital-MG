// src/pages/Cafe.jsx
import menuCafeImg from '../assets/menu-cafe.jpeg';

const Cafe = () => {
  return (
    <div className="min-h-screen bg-background flex items-center justify-center p-4 sm:p-6">
      <div className="max-w-4xl w-full flex justify-center animate-view-fade-in">
        <img
          src={menuCafeImg}
          alt="Carta de Café"
          className="w-full max-w-3xl h-auto rounded-2xl shadow-2xl border border-white/10 object-contain"
        />
      </div>
    </div>
  );
};

export default Cafe;
