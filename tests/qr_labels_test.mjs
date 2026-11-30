import assert from 'node:assert/strict';
import test from 'node:test';
import { readFile } from 'node:fs/promises';

// Load the browser ESM bundle explicitly, independent of Node's .js defaults.
const vendorSource = await readFile(new URL('../public/assets/vendor/zxing.js', import.meta.url), 'utf8');
const { BrowserMultiFormatReader, BrowserQRCodeSvgWriter } = await import(
    `data:text/javascript;base64,${Buffer.from(vendorSource).toString('base64')}`
);

test('generated labels decode to a stable article identity, independent of reused SKU', () => {
    const original = globalThis.document;
    globalThis.document = { createElementNS(ns,tag) { return {tag,attrs:{},children:[],setAttribute(k,v){this.attrs[k]=v;},appendChild(node){this.children.push(node);}}; } };
    try {
        for (const id of ['11111111-1111-4111-8111-111111111111','22222222-2222-4222-8222-222222222222']) {
            const text = `gstock:article:${id}`;
            const svg = new BrowserQRCodeSvgWriter().write(text,160,160);
            const data = new Uint8ClampedArray(160*160*4).fill(255);
            for (const {attrs:r} of svg.children) {
                for(let y=+r.y;y<+r.y+(+r.height);y++) for(let x=+r.x;x<+r.x+(+r.width);x++) {
                    const index=(y*160+x)*4;data[index]=data[index+1]=data[index+2]=0;
                }
            }
            const canvas={width:160,height:160,getContext:()=>({getImageData:()=>({data})})};
            assert.equal(new BrowserMultiFormatReader().decodeFromCanvas(canvas).getText(),text);
            assert.equal(JSON.stringify(new BrowserQRCodeSvgWriter().write(text,160,160)),JSON.stringify(svg));
        }
    } finally {globalThis.document=original;}
});
