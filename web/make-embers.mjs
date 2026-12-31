import {IcosahedronGeometry, Mesh, MeshBasicMaterial, Float32BufferAttribute} from 'three'
import {GLTFExporter} from 'three/examples/jsm/exporters/GLTFExporter.js'
import {writeFileSync} from 'node:fs'
globalThis.FileReader=class {async readAsArrayBuffer(blob){this.result=await blob.arrayBuffer();this.onloadend()}}
const g=new IcosahedronGeometry(1,0),positions=[],colors=[]
for(let i=0;i<60;i++){
 const x=Math.sin(i*787)*6,y=Math.cos(i*123)*4,z=Math.sin(i*13)*2
 const r=.004+.011*(i%7)/7
 for(let j=0;j<g.attributes.position.count;j++){
 const v=g.attributes.position
 positions.push(x+v.getX(j)*r,y+v.getY(j)*r*1.65,z+v.getZ(j)*r)
 colors.push(1,.25+.16*v.getZ(j),.035)
 }}
g.deleteAttribute('normal');g.deleteAttribute('uv')
g.setAttribute('position',new Float32BufferAttribute(positions,3))
g.setAttribute('color',new Float32BufferAttribute(colors,3))
const model=new Mesh(g,new MeshBasicMaterial({vertexColors:true}))
writeFileSync('public/embers.glb',Buffer.from(await new GLTFExporter().parseAsync(model,{binary:true})))