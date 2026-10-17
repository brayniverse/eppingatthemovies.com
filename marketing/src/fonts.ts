import { loadFont as loadLocalFont } from '@remotion/fonts';
import { loadFont as loadSourceSans } from '@remotion/google-fonts/SourceSans3';
import { staticFile } from 'remotion';

loadSourceSans('normal', { weights: ['400', '600', '700'], subsets: ['latin'] });
loadSourceSans('italic', { weights: ['400'], subsets: ['latin'] });

loadLocalFont({ family: 'Chewy', url: staticFile('fonts/Chewy-Regular.ttf'), weight: '400' });
loadLocalFont({
    family: 'Libre Baskerville',
    url: staticFile('fonts/LibreBaskerville-VariableFont_wght.ttf'),
    weight: '400 700',
    style: 'normal',
});
loadLocalFont({
    family: 'Libre Baskerville',
    url: staticFile('fonts/LibreBaskerville-Italic-VariableFont_wght.ttf'),
    weight: '400 700',
    style: 'italic',
});
