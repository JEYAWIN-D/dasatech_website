import React, { useEffect, useMemo, useRef, useState } from 'react';
import { Canvas, useFrame } from '@react-three/fiber';
import * as THREE from 'three';

interface ThreadSceneProps {
  scrollProgressRef: React.MutableRefObject<number>;
  lite?: boolean;
}

/**
 * Generates control points for the continuous thread across scroll progress [0..1]:
 * 0.00 - 0.16: Tangled loose ends (Hero)
 * 0.16 - 0.35: Unknotting tension (Problems)
 * 0.35 - 0.55: Three parallel strands (Build / Automate / Grow)
 * 0.55 - 0.78: Woven fabric wave (Products & Clients)
 * 0.78 - 1.00: Tying into a neat final loop/knot (Enquiry CTA)
 */
function buildCurvePoints(progress: number, isMobile: boolean, pointer: { x: number; y: number }): THREE.Vector3[] {
  const count = isMobile ? 22 : 34;
  const pts: THREE.Vector3[] = [];
  const p = Math.max(0, Math.min(1, progress));

  // Morph weights
  const tangleW = Math.max(0, 1 - p * 4.5);
  const waveW = Math.sin(Math.min(1, Math.max(0, (p - 0.15) / 0.5)) * Math.PI);
  const weaveW = Math.max(0, Math.min(1, (p - 0.45) / 0.25)) * Math.max(0, 1 - Math.max(0, (p - 0.8) / 0.2));
  const knotW = Math.max(0, (p - 0.78) / 0.22);

  for (let i = 0; i < count; i++) {
    const t = i / (count - 1);
    const angle = t * Math.PI * 2;

    // Base vertical/diagonal spine
    let x = (t - 0.5) * (isMobile ? 5.2 : 9.0);
    let y = Math.sin(t * Math.PI * 2) * 1.1;
    let z = 0;

    // 1. Tangled loose ends in Hero
    if (tangleW > 0.001) {
      const tx = Math.sin(t * 11.3) * 2.1 + Math.cos(t * 6.7) * 1.2 + pointer.x * 0.65;
      const ty = Math.cos(t * 9.5) * 1.5 + Math.sin(t * 5.2) * 0.9 + pointer.y * 0.45;
      const tz = Math.sin(t * 7.8) * 1.4;
      x = THREE.MathUtils.lerp(x, tx, tangleW);
      y = THREE.MathUtils.lerp(y, ty, tangleW);
      z = THREE.MathUtils.lerp(z, tz, tangleW);
    }

    // 2. Unknotting / Strands wave
    if (waveW > 0.001) {
      y += Math.sin(t * Math.PI * 4 + p * 8) * 0.55 * waveW;
      z += Math.cos(t * Math.PI * 3 + p * 6) * 0.5 * waveW;
    }

    // 3. Woven fabric oscillation
    if (weaveW > 0.001) {
      y += Math.sin(t * Math.PI * 8) * 0.35 * weaveW;
      z += Math.cos(t * Math.PI * 8) * 0.35 * weaveW;
    }

    // 4. Final knot loop around the submit CTA
    if (knotW > 0.001) {
      const kx = Math.sin(angle * 2) * 1.45;
      const ky = Math.sin(angle * 3) * 0.85 - 0.3;
      const kz = Math.cos(angle * 2) * 0.7;
      x = THREE.MathUtils.lerp(x, kx, knotW);
      y = THREE.MathUtils.lerp(y, ky, knotW);
      z = THREE.MathUtils.lerp(z, kz, knotW);
    }

    pts.push(new THREE.Vector3(x, y, z));
  }

  return pts;
}

const MorphingThread: React.FC<{ scrollProgressRef: React.MutableRefObject<number>; lite?: boolean }> = ({
  scrollProgressRef,
  lite = false,
}) => {
  const mainMeshRef = useRef<THREE.Mesh>(null);
  const goldMeshRef = useRef<THREE.Mesh>(null);
  const roseMeshRef = useRef<THREE.Mesh>(null);
  const pointerRef = useRef({ x: 0, y: 0 });
  const lastProgressRef = useRef(-1);

  const isMobile = typeof window !== 'undefined' && window.innerWidth < 768;
  const tubularSegments = isMobile || lite ? 56 : 110;
  const radialSegments = isMobile || lite ? 6 : 10;

  const initialCurve = useMemo(() => new THREE.CatmullRomCurve3(buildCurvePoints(0, isMobile, { x: 0, y: 0 })), [isMobile]);
  const mainGeom = useMemo(() => new THREE.TubeGeometry(initialCurve, tubularSegments, 0.055, radialSegments, false), [initialCurve, tubularSegments, radialSegments]);
  const goldGeom = useMemo(() => new THREE.TubeGeometry(initialCurve, tubularSegments, 0.032, radialSegments, false), [initialCurve, tubularSegments, radialSegments]);
  const roseGeom = useMemo(() => new THREE.TubeGeometry(initialCurve, tubularSegments, 0.032, radialSegments, false), [initialCurve, tubularSegments, radialSegments]);

  useEffect(() => {
    const onMove = (e: PointerEvent) => {
      pointerRef.current.x = (e.clientX / window.innerWidth - 0.5) * 2;
      pointerRef.current.y = -(e.clientY / window.innerHeight - 0.5) * 2;
    };
    window.addEventListener('pointermove', onMove, { passive: true });
    return () => {
      window.removeEventListener('pointermove', onMove);
      mainGeom.dispose();
      goldGeom.dispose();
      roseGeom.dispose();
    };
  }, [mainGeom, goldGeom, roseGeom]);

  useFrame((_, delta) => {
    const p = scrollProgressRef.current;
    // Smoothly update geometry when scroll or hero pointer moves
    if (Math.abs(p - lastProgressRef.current) > 0.0015 || p < 0.2) {
      lastProgressRef.current = p;
      const pts = buildCurvePoints(p, isMobile, pointerRef.current);
      const curve = new THREE.CatmullRomCurve3(pts);

      if (mainMeshRef.current) {
        const nextGeom = new THREE.TubeGeometry(curve, tubularSegments, 0.055, radialSegments, false);
        mainMeshRef.current.geometry.dispose();
        mainMeshRef.current.geometry = nextGeom;
      }

      // Secondary strands emerge visibly between 0.25 and 0.72 (Strands & Fabric weave)
      const strandSpread = Math.sin(Math.min(1, Math.max(0, (p - 0.22) / 0.5)) * Math.PI) * 0.45;
      if (goldMeshRef.current && roseMeshRef.current) {
        const goldPts = pts.map((v, idx) => new THREE.Vector3(v.x, v.y + strandSpread * (1 + 0.1 * Math.sin(idx)), v.z - 0.25));
        const rosePts = pts.map((v, idx) => new THREE.Vector3(v.x, v.y - strandSpread * (1 + 0.1 * Math.cos(idx)), v.z + 0.25));

        const gGeom = new THREE.TubeGeometry(new THREE.CatmullRomCurve3(goldPts), tubularSegments, 0.03, radialSegments, false);
        goldMeshRef.current.geometry.dispose();
        goldMeshRef.current.geometry = gGeom;

        const rGeom = new THREE.TubeGeometry(new THREE.CatmullRomCurve3(rosePts), tubularSegments, 0.03, radialSegments, false);
        roseMeshRef.current.geometry.dispose();
        roseMeshRef.current.geometry = rGeom;
      }
    }

    if (mainMeshRef.current) {
      mainMeshRef.current.rotation.z = THREE.MathUtils.lerp(mainMeshRef.current.rotation.z, pointerRef.current.x * 0.04, Math.min(1, delta * 3));
    }
  });

  return (
    <group>
      <ambientLight intensity={0.7} />
      <directionalLight position={[4, 6, 5]} intensity={1.4} color="#F3EEE6" />
      <directionalLight position={[-4, -3, 3]} intensity={0.6} color="#E8701A" />
      {/* Build Strand (Orange #E8701A) */}
      <mesh ref={mainMeshRef} geometry={mainGeom}>
        <meshStandardMaterial color="#E8701A" roughness={0.42} metalness={0.18} />
      </mesh>
      {/* Automate Strand (Gold #D9A441) */}
      <mesh ref={goldMeshRef} geometry={goldGeom}>
        <meshStandardMaterial color="#D9A441" roughness={0.38} metalness={0.25} />
      </mesh>
      {/* Grow Strand (Rose #C9576A) */}
      <mesh ref={roseMeshRef} geometry={roseGeom}>
        <meshStandardMaterial color="#C9576A" roughness={0.45} metalness={0.12} />
      </mesh>
    </group>
  );
};

export const ThreadCanvas: React.FC<ThreadSceneProps> = ({ scrollProgressRef, lite = false }) => {
  const [canRender3D, setCanRender3D] = useState(false);

  useEffect(() => {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced) return;

    // Check WebGL support safely
    try {
      const canvas = document.createElement('canvas');
      const gl = canvas.getContext('webgl2') || canvas.getContext('webgl');
      if (!gl) return;
    } catch {
      return;
    }

    // Defer 3D mount slightly so hero HTML & buttons paint first (LCP optimization)
    const id = window.setTimeout(() => setCanRender3D(true), 120);
    return () => window.clearTimeout(id);
  }, []);

  if (!canRender3D) {
    // Calm static SVG thread fallback for reduced-motion, no-WebGL, and initial first paint
    return (
      <div className="pointer-events-none fixed inset-0 z-0 opacity-30" aria-hidden="true">
        <svg viewBox="0 0 1440 900" fill="none" className="w-full h-full object-cover">
          <path
            d="M-60 220 C 260 60, 420 420, 740 240 C 1060 60, 1180 540, 1500 320"
            stroke="#E8701A"
            strokeWidth="3"
          />
          <path
            d="M-40 310 C 280 180, 460 510, 780 330 C 1100 150, 1220 610, 1520 410"
            stroke="#D9A441"
            strokeWidth="2"
          />
          <path
            d="M-20 400 C 300 280, 500 580, 820 420 C 1120 260, 1260 680, 1540 500"
            stroke="#C9576A"
            strokeWidth="2"
          />
        </svg>
      </div>
    );
  }

  return (
    <div className="pointer-events-none fixed inset-0 z-0 opacity-75" aria-hidden="true">
      <Canvas
        dpr={[1, 1.5]}
        camera={{ position: [0, 0, 6.2], fov: 45 }}
        gl={{ antialias: true, alpha: true, powerPreference: 'high-performance' }}
      >
        <MorphingThread scrollProgressRef={scrollProgressRef} lite={lite} />
      </Canvas>
    </div>
  );
};
