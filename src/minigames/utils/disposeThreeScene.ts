import type * as THREE from 'three';

/**
 * Recursively disposes all geometries, materials, and texture maps inside a Three.js scene
 * along with its WebGLRenderer to prevent VRAM leaks across minigame rounds and unmounts.
 */
export function disposeThreeScene(
  scene: THREE.Scene,
  renderer: THREE.WebGLRenderer,
): void {
  const disposedTextures = new Set<THREE.Texture>();
  const disposedMaterials = new Set<THREE.Material>();
  const disposedGeometries = new Set<THREE.BufferGeometry>();

  const disposeMaterial = (mat: THREE.Material) => {
    if (disposedMaterials.has(mat)) return;
    disposedMaterials.add(mat);
    const record = mat as unknown as Record<string, unknown>;
    for (const key of [
      'map',
      'alphaMap',
      'bumpMap',
      'emissiveMap',
      'envMap',
      'lightMap',
      'metalnessMap',
      'normalMap',
      'roughnessMap',
      'aoMap',
    ]) {
      const value = record[key];
      if (value && typeof value === 'object' && 'isTexture' in value) {
        const tex = value as THREE.Texture;
        if (!disposedTextures.has(tex)) {
          disposedTextures.add(tex);
          tex.dispose();
        }
      }
    }
    mat.dispose();
  };

  scene.traverse((obj) => {
    const mesh = obj as THREE.Mesh;
    if (mesh.geometry && !disposedGeometries.has(mesh.geometry)) {
      disposedGeometries.add(mesh.geometry);
      mesh.geometry.dispose();
    }
    const mat = mesh.material;
    if (Array.isArray(mat)) {
      for (const m of mat) {
        if (m) disposeMaterial(m);
      }
    } else if (mat) {
      disposeMaterial(mat);
    }
  });

  renderer.dispose();
  if (renderer.domElement && renderer.domElement.parentNode) {
    renderer.domElement.parentNode.removeChild(renderer.domElement);
  }
}
