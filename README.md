# Amazon Bedrock API Provider
The Amazon Bedrock API Provider is the [Amazon Bedrock](https://aws.amazon.com/bedrock/) Moodle [AI subsystem](https://docs.moodle.org/405/en/AI_subsystem) provider, thus enabling the usage of Amazon Bedrock API on AWS and leveraging the multiple AI models it offers, including Anthropic [Claude](https://www.anthropic.com/claude).

by [Meeple](https://www.meeplesrl.it/)

> **Moodle 5.0 – 5.3**: use the [`MOODLE_503_STABLE`](https://github.com/yedidiaklein/moodle-aiprovider_bedrock/tree/MOODLE_503_STABLE) branch (release 2.x). This `main` branch (release 1.x) is for Moodle 4.5 only; Moodle 5.0 changed the AI subsystem to provider instances, so 1.x does not install on 5.x.

**Please note**: you do need a paid subscription with AWS in order to connect this service with Moodle.

## Why Amazon Bedrock?

Amazon Bedrock offers significant advantages for European universities seeking to leverage AI while maintaining strict GDPR compliance. While providers like OpenAI may offer EU data storage options, Bedrock provides a fundamentally different architecture where all data remains within the university's own AWS account and is never transmitted to foundation model providers such as Anthropic, Cohere, or others. This means that sensitive student and research data never leaves the institution's controlled environment, providing an additional layer of data sovereignty that goes beyond geographic storage requirements. Bedrock's enterprise-grade infrastructure offers granular control over data handling, built-in privacy safeguards, comprehensive audit trails, and the ability to implement data retention policies that align with GDPR's "right to be forgotten" requirements. For educational institutions handling sensitive personal data, this contained approach significantly simplifies GDPR compliance by eliminating third-party data sharing concerns entirely, while still providing access to state-of-the-art foundation models through AWS's secure, scalable infrastructure that universities can fully control and audit.

## Installation

To install this AI provider you can download the ZIP file and install from *Administration > Site administration > Plugins > Install plugins*, or you can unzip it in the `ai/provider` folder.
This provider requires Moodle LMS 4.5, the first version to include the AI subsystem.

By default, you must provide an AWS Access Key and Secret Access Key for an AWS user with the proper permissions to use Amazon Bedrock in your AWS account. Alternatively, enable **Use the EC2 instance IAM role** to authenticate with the role attached to the EC2 instance running Moodle. In this mode, the plugin retrieves credentials from the EC2 instance metadata service, so no access keys are needed. Ensure the role grants permission to invoke the configured Bedrock models, and that the EC2 instance can access its metadata service.

Please remember to enable the models from *Bedrock configurations > Model access* in the selected region.

You need to provide the AWS region and the [models](https://docs.aws.amazon.com/bedrock/latest/userguide/models-supported.html) to use for every specific Action.

![main settings](https://github.com/user-attachments/assets/7de1082f-ad7d-405f-a4c7-da30d206b1fe)

## Tested models

Amazon Bedrock [Foundation models](https://docs.aws.amazon.com/bedrock/latest/userguide/models-regions.html) need to be enabled from Bedrock console.

We tested US and EU regions that provide models in Amazon Bedrock, including the latest Anthropic Claude Sonnet 4.6 and Amazon Nova Canvas:
- eu-west-1
    - eu.anthropic.claude-sonnet-4-6 *(default)*
    - eu.anthropic.claude-sonnet-4-5-20250929-v1:0
    - eu.anthropic.claude-haiku-4-5-20251001-v1:0
    - eu.anthropic.claude-sonnet-4-20250514-v1:0
    - eu.anthropic.claude-3-7-sonnet-20250219-v1:0
    - amazon.nova-canvas-v1:0 (Image)
- eu-central-1
    - eu.anthropic.claude-sonnet-4-6
    - eu.anthropic.claude-sonnet-4-5-20250929-v1:0
    - eu.anthropic.claude-sonnet-4-20250514-v1:0
    - eu.anthropic.claude-3-7-sonnet-20250219-v1:0
- eu-west-3
    - eu.anthropic.claude-sonnet-4-6
    - eu.anthropic.claude-sonnet-4-5-20250929-v1:0
    - eu.anthropic.claude-sonnet-4-20250514-v1:0
    - eu.anthropic.claude-3-7-sonnet-20250219-v1:0
- us-east-1
    - us.anthropic.claude-sonnet-4-6
    - us.anthropic.claude-sonnet-4-5-20250929-v1:0
    - us.anthropic.claude-sonnet-4-20250514-v1:0
    - us.anthropic.claude-3-7-sonnet-20250219-v1:0
    - us.anthropic.claude-3-5-haiku-20241022-v1:0
    - amazon.nova-canvas-v1:0 (Image)
- us-west-2
    - us.anthropic.claude-sonnet-4-6
    - us.anthropic.claude-sonnet-4-5-20250929-v1:0
    - us.anthropic.claude-sonnet-4-20250514-v1:0
    - us.anthropic.claude-3-7-sonnet-20250219-v1:0
    - anthropic.claude-3-5-haiku-20241022-v1:0

**Note**: models starting with *us.* or *eu.* use a cross-region inference to increase throughput and improve resiliency by routing the model's requests across multiple AWS Regions during peak utilization bursts. In particular, with respect to GDPR compliance, *eu.* cross-region inference routes requests to European regions.

**Note**: text generation and summarisation actions use a default `max_tokens` of **2048**. This can be raised up to 16,384 for Claude Sonnet 4.x models if longer responses are needed (requires editing the source).

## Changelog

- **1.3.1** – Don't send `temperature` to Claude models (newer ones such as Claude Sonnet 4.6 reject it); read every text block of the Claude reply; report an empty or unreadable reply as an error with the start of the raw response.
- **1.3.0** – EC2 instance IAM role authentication.

## License

2025 Meeple srl [https://www.meeplesrl.it](https://www.meeplesrl.it/)

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.

You should have received a copy of the GNU General Public License along with this program. If not, see [http://www.gnu.org/licenses/](http://www.gnu.org/licenses/).

