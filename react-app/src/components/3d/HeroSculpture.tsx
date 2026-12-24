import { Component, ReactNode, useEffect, useRef, useState } from 'react';
import { Canvas, useFrame } from '@react-three/fiber';
import * as THREE from 'three';

function ArchitecturalSculpture() {
  const outerRef = useRef<THREE.Group>(null);
  const innerRef = useRef<THREE.Mesh>(null);
  const ringRef = useRef<THREE.Mesh>(null);

  useFrame(({ clock }) => {
    const t = clock.getElapsedTime();
    if (outerRef.current) {
      outerRef.current.rotation.y = t * 0.18;
      outerRef.current.rotation.x = Math.sin(t * 0.3) * 0.12;
    }
    if (innerRef.current) {
      innerRef.current.rotation.x = -t * 0.25;
      innerRef.current.rotation.z = t * 0.15;
    }
    if (ringRef.current) {
      ringRef.current.rotation.z = -t * 0.22;
    }
  });

  return (
    <group ref={outerRef}>
      {/* Interlocking Brushed Champagne Precision Frames */}
      <mesh>
        <torusGeometry args={[1.65, 0.045, 24, 96]} />
        <meshStandardMaterial color="#C5A15A" metalness={0.85} roughness={0.22} />
      </mesh>
      <mesh ref={ringRef} rotation={[Math.PI / 3, 0.4, 0]}>
        <torusGeometry args={[1.35, 0.035, 20, 80]} />
        <meshStandardMaterial color="#B8A9C9" metalness={0.7} roughness={0.3} />
      </mesh>
      <mesh ref={innerRef}>
        <octahedronGeometry args={[0.72, 0]} />
        <meshStandardMaterial color="#30213D" metalness={0.65} roughness={0.25} wireframe />
      </mesh>
      <mesh>
        <icosahedronGeometry args={[0.42, 1]} />
        <meshStandardMaterial color="#C5A15A" metalness={0.9} roughness={0.18} />
      </mesh>
    </group>
  );
}

class CanvasErrorBoundary extends Component<{ fallback: ReactNode; children: ReactNode }, { hasError: boolean }> {
  state = { hasError: false };
  static getDerivedStateFromError() {
    return { hasError: true };
  }
  render() {
    if (this.state.hasError) return this.props.fallback;
    return this.props.children;
  }
}

function StaticPosterFallback() {
  return (
    <div className="relative w-full h-full flex items-center justify-center rounded-lg border border-champagne/25 bg-charcoal/80 overflow-hidden">
      <div className="w-48 h-48 rounded-full border border-champagne/40 flex items-center justify-center">
        <div className="w-32 h-32 rounded-full border border-lavender/30 flex items-center justify-center">
          <div className="w-12 h-12 rotate-45 border-2 border-champagne bg-plum/60" />
        </div>
      </div>
      <span className="absolute bottom-3 right-3 font-mono text-[10px] text-lavender/70 uppercase tracking-widest">
        Engineered Core
      </span>
    </div>
  );
}

export function HeroSculpture() {
  const [reducedMotion, setReducedMotion] = useState(true);

  useEffect(() => {
    const mq = window.matchMedia('(prefers-reduced-motion: reduce)');
    setReducedMotion(mq.matches);
    const onChange = (e: MediaQueryListEvent) => setReducedMotion(e.matches);
    mq.addEventListener('change', onChange);
    return () => mq.removeEventListener('change', onChange);
  }, []);

  if (reducedMotion) {
    return <StaticPosterFallback />;
  }

  return (
    <CanvasErrorBoundary fallback={<StaticPosterFallback />}>
      <div className="w-full h-full rounded-lg border border-champagne/20 bg-charcoal/50 overflow-hidden">
        <Canvas camera={{ position: [0, 0, 4.6], fov: 42 }} dpr={[1, 1.5]}>
          <ambientLight intensity={0.65} />
          <directionalLight position={[4, 5, 4]} intensity={1.8} color="#F6F2E9" />
          <pointLight position={[-4, -3, 2]} intensity={1.2} color="#C5A15A" />
          <ArchitecturalSculpture />
        </Canvas>
      </div>
    </CanvasErrorBoundary>
  );
}
