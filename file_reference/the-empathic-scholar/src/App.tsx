/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import { useState } from 'react';
import { motion } from 'motion/react';
import { User, Mail, Lock, ChevronDown, Check } from 'lucide-react';

// --- Components ---

const AbstractBackground = () => {
  return (
    <div className="relative h-full w-full overflow-hidden bg-[#0a0520]">
      {/* Animated Blobs */}
      <motion.div
        animate={{
          scale: [1, 1.2, 1],
          x: [0, 50, 0],
          y: [0, -30, 0],
        }}
        transition={{
          duration: 15,
          repeat: Infinity,
          ease: "easeInOut",
        }}
        className="absolute -top-20 -left-20 h-[500px] w-[500px] rounded-full bg-blue-600/30 blur-[100px]"
      />
      <motion.div
        animate={{
          scale: [1, 1.3, 1],
          x: [0, -40, 0],
          y: [0, 60, 0],
        }}
        transition={{
          duration: 18,
          repeat: Infinity,
          ease: "easeInOut",
        }}
        className="absolute bottom-0 -right-20 h-[600px] w-[600px] rounded-full bg-purple-600/30 blur-[120px]"
      />
      <motion.div
        animate={{
          scale: [1, 1.1, 1],
          x: [0, 30, 0],
          y: [0, 20, 0],
        }}
        transition={{
          duration: 20,
          repeat: Infinity,
          ease: "easeInOut",
        }}
        className="absolute top-1/2 left-1/4 h-[400px] w-[400px] rounded-full bg-pink-600/20 blur-[100px]"
      />

      {/* Content */}
      <div className="relative flex h-full flex-col justify-center px-12 lg:px-24">
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.8 }}
        >
          <h1 className="text-6xl font-bold tracking-tight text-white lg:text-7xl">
            Create<br />Account
          </h1>
          <p className="mt-8 text-lg font-medium text-white/70">
            Join the circle of The Empathic Scholar
          </p>
        </motion.div>
      </div>
    </div>
  );
};

const RegistrationForm = () => {
  const [role, setRole] = useState<'Siswa' | 'Guru'>('Siswa');

  return (
    <div className="flex h-full w-full items-center justify-center bg-[#fafbff] p-8 lg:p-12">
      <motion.div
        initial={{ opacity: 0, x: 20 }}
        animate={{ opacity: 1, x: 0 }}
        transition={{ duration: 0.8, delay: 0.2 }}
        className="w-full max-w-md rounded-3xl border border-gray-100 bg-white p-10 shadow-2xl shadow-gray-200/50"
      >
        <form className="space-y-6" onSubmit={(e) => e.preventDefault()}>
          <div className="space-y-1.5">
            <label className="text-[10px] font-bold tracking-widest text-gray-400 uppercase">
              Full Name
            </label>
            <div className="group relative">
              <User className="absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-gray-400 transition-colors group-focus-within:text-indigo-600" />
              <input
                type="text"
                placeholder="John Doe"
                className="w-full rounded-2xl bg-[#f3f5ff] py-4 pr-4 pl-12 text-sm font-medium text-gray-700 outline-none transition-all focus:bg-white focus:ring-2 focus:ring-indigo-100"
              />
            </div>
          </div>

          <div className="space-y-1.5">
            <label className="text-[10px] font-bold tracking-widest text-gray-400 uppercase">
              Email Address
            </label>
            <div className="group relative">
              <Mail className="absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-gray-400 transition-colors group-focus-within:text-indigo-600" />
              <input
                type="email"
                placeholder="scholar@affectra.com"
                className="w-full rounded-2xl bg-[#f3f5ff] py-4 pr-4 pl-12 text-sm font-medium text-gray-700 outline-none transition-all focus:bg-white focus:ring-2 focus:ring-indigo-100"
              />
            </div>
          </div>

          <div className="grid grid-cols-2 gap-4">
            <div className="space-y-1.5">
              <label className="text-[10px] font-bold tracking-widest text-gray-400 uppercase">
                Password
              </label>
              <div className="group relative">
                <Lock className="absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-gray-400 transition-colors group-focus-within:text-indigo-600" />
                <input
                  type="password"
                  placeholder="••••••••"
                  className="w-full rounded-2xl bg-[#f3f5ff] py-4 pr-4 pl-12 text-sm font-medium text-gray-700 outline-none transition-all focus:bg-white focus:ring-2 focus:ring-indigo-100"
                />
              </div>
            </div>
            <div className="space-y-1.5">
              <label className="text-[10px] font-bold tracking-widest text-gray-400 uppercase">
                Confirm
              </label>
              <div className="group relative">
                <Lock className="absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-gray-400 transition-colors group-focus-within:text-indigo-600" />
                <input
                  type="password"
                  placeholder="••••••••"
                  className="w-full rounded-2xl bg-[#f3f5ff] py-4 pr-4 pl-12 text-sm font-medium text-gray-700 outline-none transition-all focus:bg-white focus:ring-2 focus:ring-indigo-100"
                />
              </div>
            </div>
          </div>

          <div className="space-y-1.5">
            <label className="text-[10px] font-bold tracking-widest text-gray-400 uppercase">
              Daftar Sebagai:
            </label>
            <div className="grid grid-cols-2 gap-4">
              <button
                type="button"
                onClick={() => setRole('Siswa')}
                className={`flex h-12 items-center justify-center rounded-2xl text-sm font-bold transition-all ${
                  role === 'Siswa'
                    ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200'
                    : 'bg-[#f3f5ff] text-gray-900 hover:bg-gray-100'
                }`}
              >
                Siswa
              </button>
              <button
                type="button"
                onClick={() => setRole('Guru')}
                className={`flex h-12 items-center justify-center rounded-2xl text-sm font-bold transition-all ${
                  role === 'Guru'
                    ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200'
                    : 'bg-[#f3f5ff] text-gray-900 hover:bg-gray-100'
                }`}
              >
                Guru
              </button>
            </div>
          </div>

          <div className="space-y-1.5">
            <label className="text-[10px] font-bold tracking-widest text-gray-400 uppercase">
              Kelas
            </label>
            <div className="relative">
              <select className="w-full appearance-none rounded-2xl bg-[#f3f5ff] py-4 pr-12 pl-6 text-sm font-medium text-gray-700 outline-none transition-all focus:bg-white focus:ring-2 focus:ring-indigo-100">
                <option>X-IPA-1</option>
                <option>X-IPA-2</option>
                <option>X-IPS-1</option>
              </select>
              <ChevronDown className="pointer-events-none absolute top-1/2 right-4 h-5 w-5 -translate-y-1/2 text-gray-400" />
            </div>
          </div>

          <button
            type="submit"
            className="w-full rounded-2xl bg-indigo-600 py-4 text-sm font-bold tracking-widest text-white uppercase shadow-xl shadow-indigo-200 transition-all hover:bg-indigo-700 active:scale-[0.98]"
          >
            Daftar
          </button>

          <p className="text-center text-sm font-medium text-gray-400">
            Sudah punya akun?{' '}
            <a href="#" className="font-bold text-indigo-900 hover:underline">
              Masuk di sini
            </a>
          </p>

          <div className="flex items-center justify-center space-x-6 pt-4 text-[10px] font-bold tracking-widest text-gray-400 uppercase">
            <a href="#" className="hover:text-gray-600 transition-colors">Privacy Policy</a>
            <a href="#" className="hover:text-gray-600 transition-colors">Terms</a>
            <a href="#" className="hover:text-gray-600 transition-colors">Help</a>
          </div>
        </form>
      </motion.div>
    </div>
  );
};

export default function App() {
  return (
    <main className="flex h-screen w-full flex-col lg:flex-row overflow-hidden">
      {/* Left Pane - Abstract Background */}
      <section className="h-[300px] w-full lg:h-full lg:w-[45%] shrink-0">
        <AbstractBackground />
      </section>

      {/* Right Pane - Form */}
      <section className="flex-1 overflow-y-auto">
        <RegistrationForm />
      </section>
    </main>
  );
}

