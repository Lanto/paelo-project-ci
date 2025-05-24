const {join} = require('path');

const product = 'chrome-headless-shell';

/** @type {import("puppeteer").Configuration} */
module.exports = {
  cacheDirectory: join(__dirname, '.cache', 'puppeteer'),
  product,
}; 