#!/usr/bin/env python3
"""Thin-page check (D'Vaughn's standing rule, lint D18/D18a).

Fails (exit 1) if:
  - the landing hero contains more than: one headline (h1), ONE short line
    (a single <p>, one sentence, <= 15 words), and ONE call-to-action link; or
  - any visible text block (p / li / h2 / h3) on a checked page exceeds
    2 sentences or ~40 words, outside a <details> collapsible.

Usage: thin-page-check.py [URL ...]
  Default URLs: landing, pricing, plain-check on the local preview.
  The hero rule applies to the first URL (the landing page).
"""
import re
import sys
import urllib.request
from html.parser import HTMLParser

MAX_BLOCK_WORDS = 40
MAX_BLOCK_SENTENCES = 2
MAX_HERO_LINE_WORDS = 15
BLOCK_TAGS = {"p", "li", "h2", "h3"}
SKIP_TAGS = {"script", "style", "details", "header", "footer", "nav", "form", "textarea", "select", "code"}


class Node:
    def __init__(self, tag, attrs):
        self.tag = tag
        self.attrs = dict(attrs)
        self.children = []
        self.parts = []  # strings and child Nodes, in document order

    def classes(self):
        return self.attrs.get("class", "").split()

    def full_text(self):
        out = []
        for part in self.parts:
            out.append(part if isinstance(part, str) else part.full_text())
        return " ".join(p for p in out if p).strip()


class TreeBuilder(HTMLParser):
    VOID = {"br", "img", "input", "meta", "link", "hr"}

    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.root = Node("root", [])
        self.stack = [self.root]

    def handle_starttag(self, tag, attrs):
        node = Node(tag, attrs)
        self.stack[-1].children.append(node)
        self.stack[-1].parts.append(node)
        if tag not in self.VOID:
            self.stack.append(node)

    def handle_startendtag(self, tag, attrs):
        node = Node(tag, attrs)
        self.stack[-1].children.append(node)
        self.stack[-1].parts.append(node)

    def handle_endtag(self, tag):
        for i in range(len(self.stack) - 1, 0, -1):
            if self.stack[i].tag == tag:
                del self.stack[i:]
                return

    def handle_data(self, data):
        self.stack[-1].parts.append(data)


def walk(node, skip=False):
    skip = skip or node.tag in SKIP_TAGS
    yield node, skip
    for child in node.children:
        yield from walk(child, skip)


def sentences(text):
    return len([s for s in re.split(r"[.!?]+", text) if s.strip()])


def words(text):
    return len(text.split())


def check_hero(root, failures):
    hero = None
    for node, _ in walk(root):
        if "hero" in node.classes():
            hero = node
            break
    if hero is None:
        failures.append("hero: no element with class 'hero' found")
        return
    h1s, paras, ctas = [], [], []
    for node, _ in walk(hero):
        if node is hero:
            continue
        if node.tag == "h1":
            h1s.append(node)
        elif node.tag == "p" and node.full_text():
            paras.append(node)
        elif node.tag == "a" and "button" in node.classes():
            ctas.append(node)
    if len(h1s) != 1:
        failures.append(f"hero: expected exactly 1 headline (h1), found {len(h1s)}")
    if len(paras) > 1:
        failures.append(f"hero: {len(paras)} text lines, rule allows ONE short line")
    for p in paras:
        t = p.full_text()
        if sentences(t) > 1 or words(t) > MAX_HERO_LINE_WORDS:
            failures.append(
                f"hero: line is not one short sentence ({sentences(t)} sentences, {words(t)} words): {t!r}"
            )
    if len(ctas) > 1:
        failures.append(f"hero: {len(ctas)} CTAs, rule allows ONE")


def check_blocks(root, failures, label):
    for node, skipped in walk(root):
        if skipped or node.tag not in BLOCK_TAGS:
            continue
        text = node.full_text()
        if not text:
            continue
        if sentences(text) > MAX_BLOCK_SENTENCES or words(text) > MAX_BLOCK_WORDS:
            failures.append(
                f"{label}: <{node.tag}> block over limit "
                f"({sentences(text)} sentences, {words(text)} words): {text[:90]!r}"
            )


def fetch(url):
    with urllib.request.urlopen(url, timeout=20) as resp:
        return resp.read().decode("utf-8", "replace")


def main():
    urls = sys.argv[1:] or [
        "http://127.0.0.1:8926/",
        "http://127.0.0.1:8926/pricing",
        "http://127.0.0.1:8926/plain-check",
    ]
    failures = []
    for i, url in enumerate(urls):
        parser = TreeBuilder()
        parser.feed(fetch(url))
        if i == 0:
            check_hero(parser.root, failures)
        check_blocks(parser.root, failures, url)
    if failures:
        print("THIN-PAGE CHECK FAILED:")
        for f in failures:
            print(f"  - {f}")
        return 1
    print("THIN-PAGE CHECK PASSED")
    return 0


if __name__ == "__main__":
    sys.exit(main())
