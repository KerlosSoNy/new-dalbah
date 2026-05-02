import { DivideTextOptions } from "@/types/global";

export function divideText(
    text: string,
    numParts: number = 4,
    options: DivideTextOptions = {}
): string[] {
    const {
        preserveWords = false,
        trim = true
    } = options;
    if (text !== '' && text !== undefined) {
        if (preserveWords) {
            const words: string[] = text.split(' ');
            const wordsPerPart: number = Math.ceil(words.length / numParts);

            const parts: string[] = [];
            for (let i = 0; i < numParts; i++) {
                const start: number = i * wordsPerPart;
                const end: number = Math.min((i + 1) * wordsPerPart, words.length);
                const part: string = words.slice(start, end).join(' ');
                parts.push(trim ? part.trim() : part);
            }
            return parts;
        } else {
            const length: number = text.length;
            const partSize: number = Math.ceil(length / numParts);

            const parts: string[] = [];
            for (let i = 0; i < numParts; i++) {
                const start: number = i * partSize;
                const end: number = Math.min((i + 1) * partSize, length);
                const part: string = text.substring(start, end);
                parts.push(trim ? part.trim() : part);
            }
            return parts;
        }
    } else {
        return []
    }
}
