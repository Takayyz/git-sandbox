# Stack ワークフロー

用語は [用語集](./stack-glossary.md) を参照。

1. `gh stack init <branch>` で trunk 上に bottom を作る
2. `gh stack add <branch>` で layer を積む
3. `gh stack submit --auto` で各 layer の PR を作る
